@extends('layouts.user')

@section('title', 'Feedback Submitted')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-5">
        <section class="catalog-hero h-100 p-4 p-md-5">
            <div class="eyebrow">Submission Complete</div>
            <h1 class="display-6 catalog-title">Your note has been received.</h1>
            <p class="catalog-copy mb-4">Thank you for helping improve the library experience.</p>

            <div class="bookplate">
                <span class="bookplate-label">Reading Room Promise</span>
                <strong>Save your reference number and access code</strong>
                <span>You will need both to check status, read staff responses, or edit this submission later.</span>
            </div>
        </section>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="section-kicker">Reference Ledger</div>
                <h2 class="section-title h2">Thank you for your feedback</h2>
                <p class="small-muted mb-4">Your submission was added to the review queue. Save both details below before leaving this page.</p>

                <div class="reference-card mb-4">
                    <div class="reference-label">Reference Number</div>
                    <span class="reference-value">{{ $feedback->reference_number }}</span>
                    <div class="reference-meta">Filed on {{ $feedback->created_at->format('M d, Y h:i A') }}</div>
                </div>

                @if ($token)
                    <div class="reference-card mb-4">
                        <div class="reference-label">Access Code</div>
                        <span class="reference-value">{{ $token }}</span>
                        <div class="reference-meta">Use this with your reference number to check for staff responses.</div>
                    </div>

                    <div class="shelf-note mb-4">
                        <strong>Save both details</strong>
                        <p>For privacy, checking status requires both the reference number and access code. Anyone with both can view or update this feedback.</p>
                    </div>

                    <div class="d-grid gap-2 d-md-flex">
                        <a href="{{ route('user.feedback.status.show', ['reference' => $feedback->reference_number, 'token' => $token]) }}" class="btn btn-primary">Check Status</a>
                        <a href="{{ route('user.feedback.edit', ['reference' => $feedback->reference_number, 'token' => $token]) }}" class="btn btn-outline-primary">Edit My Submission</a>
                        <a href="{{ route('user.feedback.create') }}" class="btn btn-outline-secondary">Submit Another Feedback</a>
                    </div>
                @else
                    <a href="{{ route('user.feedback.create') }}" class="btn btn-primary">Submit Another Feedback</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
