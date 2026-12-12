from __future__ import annotations

import json
import re
from io import BytesIO
from pathlib import Path, PurePath
from typing import Annotated

import joblib
import pymupdf
from docx import Document
from fastapi import FastAPI, File, Form, HTTPException, UploadFile
from pydantic import BaseModel, Field, ValidationError
from sklearn.metrics.pairwise import cosine_similarity

MAX_FILE_BYTES = 10 * 1024 * 1024
PROJECT_ROOT = Path(__file__).resolve().parents[1]
MODEL_DIRECTORY = PROJECT_ROOT / "models"
RESUME_JOB_CLASSIFIER = joblib.load(MODEL_DIRECTORY / "careermatch_resume_job_classifier.joblib")
ROLE_VECTORIZER = joblib.load(MODEL_DIRECTORY / "it_roles_tfidf_vectorizer.pkl")
with (MODEL_DIRECTORY / "careermatch_model_info.json").open(encoding="utf-8") as model_info_file:
    MODEL_INFO = json.load(model_info_file)

SKILL_PATTERNS = {
    "Accessibility": r"\baccessibility\b",
    "AWS": r"\baws\b|amazon web services",
    "Azure": r"\bazure\b",
    "CSS": r"\bcss\b",
    "Docker": r"\bdocker\b",
    "Excel": r"\bexcel\b|microsoft excel",
    "FastAPI": r"\bfastapi\b",
    "Figma": r"\bfigma\b",
    "Flask": r"\bflask\b",
    "Git": r"\bgit\b|github|gitlab",
    "HTML": r"\bhtml5?\b",
    "Java": r"\bjava\b",
    "JavaScript": r"\bjavascript\b|\bjs\b",
    "Kubernetes": r"\bkubernetes\b|\bk8s\b",
    "Laravel": r"\blaravel\b",
    "Linux": r"\blinux\b|ubuntu|debian",
    "Networking": r"\bnetwork(?:ing)?\b|tcp/ip|dns",
    "Node.js": r"\bnode(?:\.js|js)\b",
    "Pandas": r"\bpandas\b",
    "PHP": r"\bphp\b",
    "Power BI": r"\bpower\s*bi\b",
    "Prototyping": r"\bprototyp(?:e|es|ed|ing)\b",
    "Python": r"\bpython\b",
    "React": r"\breact(?:\.js|js)?\b",
    "Security": r"\bcybersecurity\b|\binformation security\b|\bsecurity\b",
    "SIEM": r"\bsiem\b",
    "SQL": r"\bsql\b|\bpostgres(?:ql)?\b|\bmysql\b|\bsqlite\b",
    "Tableau": r"\btableau\b",
    "Terraform": r"\bterraform\b",
    "TypeScript": r"\btypescript\b|\bts\b",
    "User research": r"\buser research\b|\busability testing\b",
    "Wireframing": r"\bwirefram(?:e|es|ed|ing)\b",
}

SECTION_PATTERNS = {
    "education": r"education|academic background|degrees?",
    "certifications": r"certifications?|licenses?",
    "work_experience": r"work experience|professional experience|employment history|experience",
    "projects": r"projects?|personal projects",
}

app = FastAPI(
    title="CareerMatch Resume Analysis API",
    version="0.1.0",
    description="Extracts resume text and ranks supplied job profiles with TF-IDF similarity.",
)


class JobInput(BaseModel):
    id: int
    title: str
    description: str
    required_skills: list[str] = Field(default_factory=list)
    qualifications: str | None = None


def extract_pdf(contents: bytes) -> str:
    try:
        with pymupdf.open(stream=contents, filetype="pdf") as document:
            return "\n".join(page.get_text("text") for page in document)
    except Exception as error:
        raise HTTPException(status_code=422, detail="The PDF could not be read.") from error


def extract_docx(contents: bytes) -> str:
    try:
        document = Document(BytesIO(contents))
        paragraphs = [paragraph.text for paragraph in document.paragraphs if paragraph.text.strip()]
        cells = [cell.text for table in document.tables for row in table.rows for cell in row.cells]
        return "\n".join([*paragraphs, *cells])
    except Exception as error:
        raise HTTPException(status_code=422, detail="The DOCX file could not be read.") from error


def extract_profile(text: str, listed_skills: set[str]) -> dict[str, object]:
    lowered_text = text.casefold()
    detected_skills = {
        skill for skill, pattern in SKILL_PATTERNS.items()
        if re.search(pattern, lowered_text, flags=re.IGNORECASE)
    }

    for skill in listed_skills:
        normalized_skill = skill.strip()
        if len(normalized_skill) < 2:
            continue
        skill_pattern = rf"(?<!\w){re.escape(normalized_skill)}(?!\w)"
        if re.search(skill_pattern, text, flags=re.IGNORECASE):
            detected_skills.add(normalized_skill)

    technical_skills = sorted(detected_skills, key=str.casefold)

    lines = text.splitlines()
    headings: list[tuple[int, str]] = []
    for line_number, line in enumerate(lines):
        heading = line.strip().strip(":- ").casefold()
        if len(heading) > 60:
            continue
        for section, pattern in SECTION_PATTERNS.items():
            if re.fullmatch(pattern, heading, flags=re.IGNORECASE):
                headings.append((line_number, section))
                break

    sections: dict[str, str] = {section: "" for section in SECTION_PATTERNS}
    for heading_index, (line_number, section) in enumerate(headings):
        end_line = headings[heading_index + 1][0] if heading_index + 1 < len(headings) else len(lines)
        section_text = "\n".join(lines[line_number + 1:end_line]).strip()
        sections[section] = section_text[:4000]

    return {
        "technical_skills": technical_skills,
        "education": sections["education"],
        "certifications": sections["certifications"],
        "work_experience": sections["work_experience"],
        "projects": sections["projects"],
    }


def rank_jobs(resume_text: str, jobs: list[JobInput], resume_skills: set[str]) -> list[dict[str, object]]:
    if not jobs:
        return []

    job_texts = [
        " ".join([job.title, job.description, " ".join(job.required_skills), job.qualifications or ""])
        for job in jobs
    ]
    try:
        resume_vector = ROLE_VECTORIZER.transform([resume_text])
        role_vectors = ROLE_VECTORIZER.transform(job_texts)
        text_scores = cosine_similarity(resume_vector, role_vectors).flatten()
    except ValueError:
        text_scores = [0.0] * len(jobs)

    combined_documents = [f"{resume_text}\n{job_text}" for job_text in job_texts]
    model_labels = RESUME_JOB_CLASSIFIER.predict(combined_documents)

    recommendations: list[dict[str, object]] = []
    for job, text_score, model_label in zip(jobs, text_scores, model_labels, strict=True):
        required_skills = {skill.casefold() for skill in job.required_skills}
        matching_skills = sorted(
            (skill for skill in job.required_skills if skill.casefold() in resume_skills),
            key=str.casefold,
        )
        missing_skills = sorted(
            (skill for skill in job.required_skills if skill.casefold() not in resume_skills),
            key=str.casefold,
        )
        skill_score = len(matching_skills) / len(required_skills) if required_skills else 0.0
        combined_score = (0.75 * float(text_score) + 0.25 * skill_score) if required_skills else float(text_score)
        percentage = round(min(100.0, max(0.0, combined_score * 100)), 2)
        explanation = (
            f"Text similarity: {float(text_score) * 100:.1f}%. "
            f"Matched {len(matching_skills)} of {len(required_skills)} listed skills."
        )
        recommendations.append({
            "job_id": job.id,
            "match_score": percentage,
            "model_label": str(model_label),
            "matching_skills": matching_skills,
            "missing_skills": missing_skills,
            "explanation": explanation,
        })

    return sorted(recommendations, key=lambda item: (-float(item["match_score"]), int(item["job_id"])))[:10]


@app.get("/health")
def health() -> dict[str, str]:
    return {
        "status": "ok",
        "classifier": str(MODEL_INFO.get("classifier", "unknown")),
        "vectorizer": str(MODEL_INFO.get("vectorizer", "unknown")),
    }


@app.post("/analyze")
async def analyze_resume(
    file: Annotated[UploadFile, File()],
    jobs_json: Annotated[str, Form(alias="jobs")],
) -> dict[str, object]:
    contents = await file.read(MAX_FILE_BYTES + 1)
    if len(contents) > MAX_FILE_BYTES:
        raise HTTPException(status_code=413, detail="The resume exceeds the 10 MB limit.")

    extension = PurePath(file.filename or "").suffix.casefold()
    if extension == ".pdf":
        extracted_text = extract_pdf(contents)
    elif extension == ".docx":
        extracted_text = extract_docx(contents)
    else:
        raise HTTPException(status_code=415, detail="Upload a PDF or DOCX resume.")

    if not extracted_text.strip():
        raise HTTPException(
            status_code=422,
            detail="No readable text was found. This first version does not process scanned image-only PDFs.",
        )

    try:
        raw_jobs = json.loads(jobs_json)
        jobs = [JobInput.model_validate(item) for item in raw_jobs]
    except (json.JSONDecodeError, TypeError, ValidationError) as error:
        raise HTTPException(status_code=422, detail="The supplied job profiles are invalid.") from error

    listed_skills = {
        skill
        for job in jobs
        for skill in job.required_skills
        if skill.strip()
    }
    profile = extract_profile(extracted_text, listed_skills)
    resume_skills = {skill.casefold() for skill in profile["technical_skills"]}

    return {
        "extracted_text": extracted_text,
        "profile": profile,
        "recommendations": rank_jobs(extracted_text, jobs, resume_skills),
    }
