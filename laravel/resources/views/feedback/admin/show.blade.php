@extends('layouts.admin')

@section('title', 'Feedback Details')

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

<div class="d-flex justify-content-between align-items-end mb-4 gap-3">
    <div>
        <div class="section-kicker">Submission Record</div>
        <h1 class="section-title h1 mb-2">Feedback Details</h1>
        <p class="small-muted mb-0">Review the message, update status, and respond.</p>
    </div>
    <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body p-4 p-md-5">
                <div class="section-kicker">Catalog Entry</div>
                <div class="reference-card mb-4">
                    <div class="reference-label">Reference Number</div>
                    <span class="reference-value">{{ $feedback->reference_number }}</span>
                    <div class="reference-meta">
                        <span class="badge text-bg-{{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $feedback->status)) }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="small-muted">Submitted By</div>
                        <div>{{ $feedback->display_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small-muted">Category</div>
                        <div>{{ $feedback->category }}</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="small-muted">Submitted At</div>
                    <div>{{ $feedback->created_at->format('M d, Y h:i A') }}</div>
                </div>

                <div>
                    <div class="small-muted">Message</div>
                    <div class="message-panel">{{ $feedback->message }}</div>
                </div>

                @if ($feedback->admin_response)
                    <div class="mt-3">
                        <div class="small-muted">Latest Admin Response</div>
                        <div class="message-panel">{{ $feedback->admin_response }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="section-kicker">Workflow</div>
                <h2 class="section-title h4">Update Status</h2>
                <form method="POST" action="{{ route('admin.feedback.status', $feedback) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" {{ $feedback->status === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="admin_response" class="form-label">Staff Response</label>
                        <textarea id="admin_response" name="admin_response" rows="5" class="form-control" maxlength="2000">{{ old('admin_response', $feedback->admin_response) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Update</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <div class="section-kicker">Archive Control</div>
                <h2 class="section-title h4 text-danger">Archive Feedback</h2>
                <p class="small-muted">Move this record to the archive.</p>
                <form method="POST" action="{{ route('admin.feedback.destroy', $feedback) }}" onsubmit="return confirm('Archive this feedback?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Archive</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
