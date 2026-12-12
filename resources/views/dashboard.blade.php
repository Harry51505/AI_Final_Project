@extends('layouts.app')

@section('title', 'Your dashboard')

@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <div class="eyebrow mb-2">Your workspace</div>
            <h1 class="h2 fw-bold mb-1">Resume dashboard</h1>
            <p class="text-muted mb-0">Upload a resume to build a skills profile and explore role matches and current openings.</p>
        </div>
        <div class="text-md-end"><div class="score">{{ $liveJobs->count() }}</div><div class="small text-muted">live vacancies</div><div class="small text-muted mt-1">{{ $activeJobCount }} role profiles</div></div>
    </div>
    <div class="alert alert-light border small text-muted" role="note">
        Similarity scores compare resume text and listed skills. The trained model label reflects patterns in its training labels; it is not a hiring probability or recruiter-verified assessment.
    </div>

    @if (session('status'))
        <div class="alert alert-info" role="status">{{ session('status') }}</div>
    @endif

    <section class="card p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                <div class="eyebrow mb-2">Start with your resume</div>
                <h2 class="h4 fw-bold">Get a personalized starting point</h2>
                <p class="text-muted mb-0">PDF or DOCX · Maximum 10 MB · Stored privately in your account.</p>
            </div>
            <div class="col-lg-7">
                <form method="POST" action="{{ route('resumes.store') }}" enctype="multipart/form-data" class="upload-box p-3 p-md-4">
                    @csrf
                    <label class="form-label fw-semibold" for="resume">Choose a resume file</label>
                    <div class="input-group">
                        <input class="form-control" id="resume" name="resume" type="file" accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
                        <button class="btn btn-primary px-4" type="submit">Analyze resume</button>
                    </div>
                    @error('resume')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </form>
            </div>
        </div>
        <div class="small text-muted mt-3">Recommendations can include role reference profiles from your supplied dataset and live vacancies. Application links are shown for verified listings; check the employer page for current availability.</div>
    </section>

    <section class="mb-5" aria-labelledby="live-openings-heading">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
            <div>
                <div class="eyebrow mb-2">Current opportunities</div>
                <h2 id="live-openings-heading" class="h4 fw-bold mb-0">Live openings</h2>
            </div>
            <span class="small text-muted">Check the employer page for current availability.</span>
        </div>
        <div class="row g-3">
            @forelse ($liveJobs as $job)
                <div class="col-lg-6">
                    <article class="card h-100 p-4">
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
                            <div>
                                <h3 class="h5 fw-bold mb-1">{{ $job->title }}</h3>
                                <div class="small text-muted">{{ $job->company }} · {{ $job->location }} · {{ $job->employment_type }}</div>
                            </div>
                            <span class="badge text-bg-success">Live vacancy</span>
                        </div>
                        <p class="small mb-2">{{ $job->description }}</p>
                        <p class="small text-muted mb-3">
                            Posted: {{ $job->posted_at?->format('M j, Y') ?? 'Not provided' }}
                            @if ($job->verified_at)
                                · Checked: {{ $job->verified_at->format('M j, Y') }}
                            @endif
                            @if ($job->source_url)
                                · <a href="{{ $job->source_url }}" target="_blank" rel="noopener noreferrer">Job details</a>
                            @endif
                        </p>
                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <a class="btn btn-sm btn-primary" href="{{ $job->application_url }}" target="_blank" rel="noopener noreferrer">Apply / view opening</a>
                            <span class="small text-muted align-self-center">{{ implode(' · ', array_slice($job->required_skills ?? [], 0, 5)) }}</span>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><p class="text-muted mb-0">No current openings are available.</p></div>
            @endforelse
        </div>
    </section>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h4 fw-bold mb-0">Your resumes</h2>
        <span class="small text-muted">{{ $resumes->count() }} {{ $resumes->count() === 1 ? 'resume' : 'resumes' }}</span>
    </div>

    @forelse ($resumes as $resume)
        <section class="card p-4 p-lg-5 mb-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h3 class="h5 fw-bold mb-1">{{ $resume->original_filename }}</h3>
                    <div class="small text-muted">Uploaded {{ $resume->created_at->format('M j, Y · g:i a') }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if ($resume->status === 'completed')
                        <span class="badge rounded-pill text-bg-success">Analysis complete</span>
                    @elseif ($resume->status === 'failed')
                        <span class="badge rounded-pill text-bg-warning">Analysis unavailable</span>
                    @else
                        <span class="badge rounded-pill text-bg-secondary">{{ ucfirst($resume->status) }}</span>
                    @endif
                    <form method="POST" action="{{ route('resumes.destroy', $resume) }}" onsubmit="return confirm('Delete this resume and its analysis?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                    </form>
                </div>
            </div>

            @if ($resume->extracted_profile)
                <div class="row g-4 mb-4">
                    <div class="col-lg-5">
                        <h4 class="h6 fw-bold">Technical skills detected</h4>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse (($resume->extracted_profile['technical_skills'] ?? []) as $skill)
                                <span class="badge rounded-pill skill-chip px-3 py-2">{{ $skill }}</span>
                            @empty
                                <span class="small text-muted">No skills from the starter vocabulary were detected.</span>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <h4 class="h6 fw-bold">Sections found</h4>
                        <div class="row g-2 small">
                            @foreach (['education' => 'Education', 'certifications' => 'Certifications', 'work_experience' => 'Work experience', 'projects' => 'Projects'] as $key => $label)
                                <div class="col-sm-6"><span class="text-muted">{{ $label }}:</span> {{ filled($resume->extracted_profile[$key] ?? '') ? 'Found' : 'Not found' }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <details class="mb-4">
                    <summary class="fw-semibold">Review extracted resume sections</summary>
                    <div class="row g-3 pt-3">
                        @foreach (['education' => 'Education', 'certifications' => 'Certifications', 'work_experience' => 'Work experience', 'projects' => 'Projects'] as $key => $label)
                            @if (filled($resume->extracted_profile[$key] ?? ''))
                                <div class="col-lg-6">
                                    <h5 class="h6 fw-bold">{{ $label }}</h5>
                                    <p class="small text-muted mb-0" style="white-space: pre-line">{{ $resume->extracted_profile[$key] }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </details>

                <hr class="my-4">
                <h4 class="h5 fw-bold mb-3">Recommended roles and openings</h4>
                @forelse ($resume->recommendations as $recommendation)
                    <article class="border rounded-4 p-3 p-md-4 mb-3">
                        <div class="row align-items-start g-3">
                            <div class="col-md">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <h5 class="h6 fw-bold mb-0">{{ $recommendation->job->title }}</h5>
                                    @if ($recommendation->job->is_sample)
                                        <span class="badge text-bg-light border">Role reference · not a vacancy</span>
                                    @else
                                        <span class="badge text-bg-success">Live vacancy</span>
                                    @endif
                                </div>
                                <div class="small text-muted mb-3">
                                    {{ $recommendation->job->company ?? 'Illustrative role profile' }}
                                    @if ($recommendation->job->location) · {{ $recommendation->job->location }} @endif
                                    @if ($recommendation->job->employment_type) · {{ $recommendation->job->employment_type }} @endif
                                </div>
                                <p class="small mb-2">{{ $recommendation->job->description }}</p>
                                @if ($recommendation->job->qualifications)
                                    <p class="small mb-2"><span class="fw-semibold">Qualifications:</span> {{ $recommendation->job->qualifications }}</p>
                                @endif
                                <p class="small text-muted mb-3">
                                    Posted: {{ $recommendation->job->posted_at?->format('M j, Y') ?? 'Not provided' }}
                                    @if (! $recommendation->job->is_sample && $recommendation->job->verified_at)
                                        · Checked: {{ $recommendation->job->verified_at->format('M j, Y') }}
                                    @endif
                                    · Source: {{ $recommendation->job->source_label }}
                                    @if ($recommendation->job->source_url)
                                        · <a href="{{ $recommendation->job->source_url }}" target="_blank" rel="noopener noreferrer">View source</a>
                                    @endif
                                </p>
                                <p class="small text-muted mb-3">{{ $recommendation->explanation }}</p>
                                <div class="small fw-semibold mb-2">Skills in your resume</div>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @forelse ($recommendation->matching_skills as $skill)
                                        <span class="badge rounded-pill skill-chip px-3 py-2">{{ $skill }}</span>
                                    @empty
                                        <span class="small text-muted">No listed skills detected as a match.</span>
                                    @endforelse
                                </div>
                                <div class="small fw-semibold mb-2">Skills to build</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @forelse ($recommendation->missing_skills as $skill)
                                        <span class="badge rounded-pill skill-missing px-3 py-2">{{ $skill }}</span>
                                    @empty
                                        <span class="small text-muted">All listed skills were detected.</span>
                                    @endforelse
                                </div>
                            </div>
                            <div class="col-md-auto text-md-end">
                                <div class="score">{{ number_format($recommendation->match_score, 0) }}%</div>
                                <div class="small text-muted mb-2">text similarity score</div>
                                @if ($recommendation->model_label)
                                    <div class="small mb-2"><span class="badge text-bg-light border">Model label: {{ ucfirst(str_replace('_', ' ', $recommendation->model_label)) }}</span></div>
                                @endif
                                @if ($recommendation->job->application_url)
                                    <a class="btn btn-sm btn-primary" href="{{ $recommendation->job->application_url }}" target="_blank" rel="noopener noreferrer">Apply / view opening</a>
                                @else
                                    <span class="small text-muted">No live application link</span>
                                @endif
                            </div>
                            <div class="col-12"><div class="progress" role="progressbar" aria-label="{{ $recommendation->job->title }} compatibility" aria-valuenow="{{ $recommendation->match_score }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $recommendation->match_score }}%"></div></div></div>
                        </div>
                    </article>
                @empty
                    <p class="text-muted mb-0">No role profiles are available yet. Add jobs to the catalog to see recommendations.</p>
                @endforelse
            @elseif ($resume->status === 'failed')
                <p class="text-muted mb-0">This resume remains private. Start the local Python API and upload the file again to retry analysis.</p>
            @endif
        </section>
    @empty
        <section class="card p-5 text-center">
            <div class="eyebrow mb-2">Your analysis will appear here</div>
            <h3 class="h5 fw-bold">No resumes uploaded yet</h3>
            <p class="text-muted mb-0">Choose a PDF or DOCX file above to get started.</p>
        </section>
    @endforelse
@endsection
