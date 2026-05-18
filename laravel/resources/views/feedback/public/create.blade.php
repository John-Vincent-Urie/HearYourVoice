@extends('layouts.user')

@section('title', 'Submit Feedback')

@section('content')
<div class="row g-4 align-items-stretch">
    <div class="col-lg-5">
        <section class="catalog-hero h-100 p-4 p-md-5">
            <div class="eyebrow">Community Reading Room</div>
            <h1 class="display-5 catalog-title">Share a note with the library team.</h1>
            <p class="catalog-copy mb-4">Send a suggestion, concern, or request. You can include your name or submit anonymously.</p>

            <div class="bookplate mb-3">
                <span class="bookplate-label">Open Ledger</span>
                <strong>Keep your reference number</strong>
                <span>After submitting, you can return later to update your entry while it remains active.</span>
            </div>

            <div class="shelf-note mb-3">
                <strong>What belongs here</strong>
                <ul class="library-list">
                    <li>Book, media, or program suggestions</li>
                    <li>Comments about spaces or service</li>
                    <li>Concerns for staff review</li>
                </ul>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-sm-6">
                    <div class="stat-card h-100">
                        <div class="card-body p-3">
                            <div class="small-muted">Submission Mode</div>
                            <span class="stat-value fs-3">Open</span>
                            <div class="small-muted mt-2">Named or anonymous</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="stat-card h-100">
                        <div class="card-body p-3">
                            <div class="small-muted">Follow-Up</div>
                            <span class="stat-value fs-3">Tracked</span>
                            <div class="small-muted mt-2">Reference number provided</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body p-4 p-md-5">
                <div class="section-kicker">Suggestion Ledger</div>
                <h2 class="section-title h2">Library Digital Suggestion Box</h2>
                <p class="small-muted mb-4">Tell us what happened, what you need, or what could be better.</p>

                <div class="note-band mb-4">
                    <strong>Privacy note</strong>
                    <p>If you submit anonymously, your name is not required.</p>
                </div>

                <form method="POST" action="{{ route('user.feedback.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Name (optional)</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="120" placeholder="Your name">
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="is_anonymous" name="is_anonymous" {{ old('is_anonymous') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_anonymous">Submit anonymously</label>
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-select" required>
                            <option value="">Select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label">Suggestion / Concern</label>
                        <textarea id="message" name="message" rows="7" class="form-control" maxlength="2000" required placeholder="Tell the library team what would improve the experience for you.">{{ old('message') }}</textarea>
                    </div>

                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <button type="submit" class="btn btn-primary">Submit Feedback</button>
                        <span class="small-muted">Sent to the review queue.</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
