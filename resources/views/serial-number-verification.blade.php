@extends('layouts.public-service')

@section('title', 'NSTP Serial Number Verification')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/serial-number-verification.css') }}?v={{ substr(sha1_file(public_path('css/serial-number-verification.css')), 0, 12) }}">
@endpush

@section('content')
<section class="serial-verifier-hero">
    <div class="page-shell serial-verifier-grid">
        <div class="serial-verifier-intro">
            <p class="eyebrow dark"><span></span>Official public verification service</p>
            <h1>Find an NSTP<br><em>serial number.</em></h1>
            <p class="serial-verifier-lead">Enter the student's complete registered name to find the corresponding official NSTP serial record encoded by the authorized NSTP Office.</p>
            <ul class="serial-trust-list" aria-label="Verification service benefits">
                <li><span aria-hidden="true">✓</span><div><strong>Official source</strong><small>Checks the institution's recorded serial-number releases.</small></div></li>
                <li><span aria-hidden="true">⌕</span><div><strong>Name-based lookup</strong><small>Uses the student's complete registered name.</small></div></li>
                <li><span aria-hidden="true">◈</span><div><strong>Privacy-conscious</strong><small>Only essential completion details are shown publicly.</small></div></li>
            </ul>
        </div>

        <div class="serial-verifier-card">
            <img class="serial-verifier-mascot" src="{{ asset('images/characters/snapie-qr.webp') }}" alt="" aria-hidden="true">
            <div class="serial-card-heading">
                <span class="serial-card-icon" aria-hidden="true">✓</span>
                <div><small>Record lookup</small><h2>Enter the student's full name</h2></div>
            </div>
            <p class="serial-card-copy">Use the complete name exactly as it appears in the official student record.</p>
            <form method="GET" action="{{ route('serial-numbers.verify') }}#verification-result" class="serial-verifier-form">
                <label for="student_name">Student's complete name</label>
                <div class="serial-input-wrap">
                    <span aria-hidden="true">⌕</span>
                    <input id="student_name" name="student_name" value="{{ request('student_name') }}" maxlength="160" autocomplete="name" spellcheck="false" required aria-describedby="student-name-example" placeholder="Juan Santos Santos">
                </div>
                <small id="student-name-example">Enter the full registered name, including the middle name when applicable.</small>
                <button class="serial-verify-button" type="submit">Find official serial record</button>
            </form>
            <div class="serial-privacy-note"><span aria-hidden="true">i</span><p><strong>No account is required.</strong> This lookup does not modify the official student record.</p></div>
        </div>
    </div>
</section>

@if($searched)
<section class="serial-result-section" id="verification-result" aria-live="polite">
    <div class="page-shell serial-result-shell">
        @if($serialRecord)
            <article class="serial-result-card is-verified">
                <div class="serial-result-heading">
                    <span class="serial-result-icon" aria-hidden="true">✓</span>
                    <div><p>Verified official record</p><h2>Official serial number found</h2><span>The student's name matches an NSTP record encoded by the authorized office.</span></div>
                    <strong class="serial-valid-badge"><i></i> Verified</strong>
                </div>
                <div class="serial-number-banner"><span>NSTP serial number</span><strong>{{ $serialRecord->serial_number }}</strong></div>
                <dl class="serial-record-grid">
                    <div><dt>Graduate</dt><dd>{{ $serialRecord->student->name }}</dd></div>
                    <div><dt>NSTP component</dt><dd>{{ $serialRecord->release->component->code }}<small>{{ $serialRecord->release->component->name }}</small></dd></div>
                    <div><dt>Academic year</dt><dd>{{ $serialRecord->release->academic_year }}</dd></div>
                    <div><dt>Semester</dt><dd>{{ \App\Models\NstpSection::SEMESTERS[$serialRecord->release->semester] ?? str($serialRecord->release->semester)->headline() }}</dd></div>
                    <div><dt>Record received</dt><dd>{{ $serialRecord->release->received_at->format('F j, Y') }}</dd></div>
                    <div><dt>Record status</dt><dd><span class="serial-inline-status">Officially recorded</span></dd></div>
                </dl>
                <div class="serial-result-actions">
                    <div><small>Next step</small><strong>Need a certification or correction?</strong><span>Send a records and assistance request to the NSTP Office.</span></div>
                    <a class="serial-secondary-button" href="{{ route('service-requests.create') }}">Request records assistance</a>
                    <a class="serial-text-button" href="{{ route('serial-numbers.verify') }}">Verify another number</a>
                </div>
            </article>
        @else
            <article class="serial-result-card is-invalid" role="alert">
                <div class="serial-result-heading">
                    <span class="serial-result-icon" aria-hidden="true">!</span>
                    <div><p>Verification unsuccessful</p><h2>No official record found for this name</h2><span>We could not find an exact full-name match in the recorded NSTP serial releases.</span></div>
                </div>
                <div class="serial-invalid-number"><span>Searched student name</span><strong>{{ request('student_name') }}</strong></div>
                <ol class="serial-checklist">
                    <li><span>1</span>Check the spelling and order of the student's name.</li>
                    <li><span>2</span>Include the complete middle name when it appears in the record.</li>
                    <li><span>3</span>Contact the NSTP Office if the student should already have a serial number.</li>
                </ol>
                <div class="serial-result-actions">
                    <div><strong>Still unable to verify?</strong><span>The NSTP Office can review the record details.</span></div>
                    <a class="serial-secondary-button" href="{{ route('service-requests.create') }}">Contact the NSTP Office</a>
                    <a class="serial-text-button" href="#student_name">Try again</a>
                </div>
            </article>
        @endif
    </div>
</section>
@endif
@endsection
