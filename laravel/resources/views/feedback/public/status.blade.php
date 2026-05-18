@extends('layouts.user')

@section('title', 'Feedback Status')

@section('content')
@php
    $statusClass = match ($feedback->status) {
        'new' => 'secondary',
        'in_review' => 'warning',
        'resolved' => 'success',
        'closed' => 'dark',
        default => 'secondary',
    };
@endphp

<div class="row g-4 align-items-start">
    <div class="col-lg-5">
        <section class="catalog-hero p-4 p-md-5">
            <div class="eyebrow">Feedback Status</div>
            <h1 class="display-6 catalog-title">Your library response page.</h1>
            <p class="catalog-copy mb-4">Track the current status and read any response from the library team.</p>

            <div class="reference-card mb-3">
                <div class="reference-label">Reference Number</div>
                <span class="reference-value">{{ $feedback->reference_number }}</span>
                <div class="reference-meta">
                    <span class="badge text-bg-{{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $feedback->status)) }}</span>
                </div>
            </div>

            <a href="{{ route('user.feedback.edit', ['reference' => $feedback->reference_number, 'token' => $token]) }}" class="btn btn-primary">Edit Submission</a>
        </section>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="section-kicker">Library Response</div>
                <h2 class="section-title h2">Response From Staff</h2>

                @if ($feedback->admin_response)
                    <div class="message-panel mb-4">{{ $feedback->admin_response }}</div>
                @else
                    <div class="note-band mb-4">
                        <strong>No response yet</strong>
                        <p>The library team has not added a response yet. Check this page again later using the same reference number and access code.</p>
                    </div>
                @endif

                <div class="section-kicker">Original Message</div>
                <div class="message-panel">{{ $feedback->message }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
