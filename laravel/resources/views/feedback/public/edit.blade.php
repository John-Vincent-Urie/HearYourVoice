@extends('layouts.user')

@section('title', 'Edit Feedback')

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
        <section class="catalog-hero p-4 p-md-5 mb-4">
            <div class="eyebrow">Edit Ledger Entry</div>
            <h1 class="display-6 catalog-title">Update your library note.</h1>
            <p class="catalog-copy mb-4">Check the current status and make changes while the record is still active.</p>

            <div class="reference-card mb-3">
                <div class="reference-label">Reference Number</div>
                <span class="reference-value">{{ $feedback->reference_number }}</span>
                <div class="reference-meta">Current status</div>
                <div class="mt-2">
                    <span class="badge text-bg-{{ $statusClass }}">{{ str_replace('_', ' ', ucfirst($feedback->status)) }}</span>
                </div>
            </div>

            <div class="bookplate">
                <span class="bookplate-label">Editing Policy</span>
                <strong>{{ $feedback->status === 'closed' ? 'This record is now closed.' : 'Updates remain open while the record is active.' }}</strong>
                <span>{{ $feedback->status === 'closed' ? 'Closed submissions are preserved and can no longer be changed.' : 'You can revise the name, category, or message.' }}</span>
            </div>
        </section>

        @if ($feedback->admin_response)
            <div class="card">
                <div class="card-body p-4">
                    <div class="section-kicker">Library Response</div>
                    <h2 class="section-title h4">Latest note from the library team</h2>
                    <div class="message-panel">{{ $feedback->admin_response }}</div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="section-kicker">Revision Desk</div>
                <h2 class="section-title h2">Edit Feedback</h2>
                <p class="small-muted mb-4">Save changes to replace your original message.</p>

                @if ($feedback->status === 'closed')
                    <div class="note-band mb-4">
                        <strong>Record closed</strong>
                        <p>This submission has been closed by the library team, so the form is now read-only.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.feedback.update', ['reference' => $feedback->reference_number, 'token' => $feedback->edit_token]) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name (optional)</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $feedback->name) }}" maxlength="120" {{ $feedback->status === 'closed' ? 'disabled' : '' }}>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="is_anonymous" name="is_anonymous" {{ old('is_anonymous', $feedback->is_anonymous) ? 'checked' : '' }} {{ $feedback->status === 'closed' ? 'disabled' : '' }}>
                        <label class="form-check-label" for="is_anonymous">Submit anonymously</label>
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-select" required {{ $feedback->status === 'closed' ? 'disabled' : '' }}>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" {{ old('category', $feedback->category) === $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label">Suggestion / Concern</label>
                        <textarea id="message" name="message" rows="7" class="form-control" maxlength="2000" required {{ $feedback->status === 'closed' ? 'disabled' : '' }}>{{ old('message', $feedback->message) }}</textarea>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if ($feedback->status !== 'closed')
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        @endif
                        <a href="{{ route('user.feedback.create') }}" class="btn btn-outline-secondary">Back to Form</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
