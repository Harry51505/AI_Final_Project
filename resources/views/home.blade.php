@extends('layouts.app')

@section('title', 'Find your next IT role')

@section('content')
    <section class="hero-panel p-4 p-md-5 mb-4 mb-lg-5">
        <div class="row align-items-center g-4 py-lg-3">
            <div class="col-lg-7">
                <div class="eyebrow mb-3">A clearer next step</div>
                <h1 class="display-4 fw-bold mb-3">Find the IT roles that fit your experience.</h1>
                <p class="lead text-muted mb-4">Upload a resume to see relevant role matches, the skills you already bring, and areas you may want to build next.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary btn-lg px-4" href="{{ route('register') }}">Get started</a>
                    <a class="btn btn-outline-secondary btn-lg px-4" href="{{ route('login') }}">I already have an account</a>
                </div>
                <p class="small text-muted mt-3 mb-0">Your resume is stored privately and attached to your account.</p>
            </div>
            <div class="col-lg-5">
                <div class="card p-4 bg-white">
                    <div class="eyebrow mb-3">How it works</div>
                    <div class="d-flex gap-3 mb-3"><span class="badge rounded-pill text-bg-primary">01</span><div><strong>Upload a resume</strong><div class="small text-muted">PDF and DOCX, up to 10 MB.</div></div></div>
                    <div class="d-flex gap-3 mb-3"><span class="badge rounded-pill text-bg-primary">02</span><div><strong>Review your profile</strong><div class="small text-muted">Skills and sections found in the document.</div></div></div>
                    <div class="d-flex gap-3"><span class="badge rounded-pill text-bg-primary">03</span><div><strong>Explore role matches</strong><div class="small text-muted">Similarity scores with skill overlap and gaps.</div></div></div>
                    <hr>
                    <div class="small text-muted">The catalog contains role reference profiles from your supplied dataset, not live vacancies. Application links appear only for verified listings.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-3">
        <div class="col-md-4"><div class="card p-4 h-100"><div class="eyebrow mb-2">Resume analysis</div><h2 class="h5">Turn your resume into a skills profile</h2><p class="text-muted mb-0">Extract technical skills, education, certifications, projects, and work experience.</p></div></div>
        <div class="col-md-4"><div class="card p-4 h-100"><div class="eyebrow mb-2">Text similarity</div><h2 class="h5">Compare more than keywords</h2><p class="text-muted mb-0">TF-IDF and cosine similarity compare resume text with role descriptions.</p></div></div>
        <div class="col-md-4"><div class="card p-4 h-100"><div class="eyebrow mb-2">Skill gaps</div><h2 class="h5">See what to strengthen</h2><p class="text-muted mb-0">Review matching skills and listed requirements not found in your resume.</p></div></div>
    </section>
@endsection
