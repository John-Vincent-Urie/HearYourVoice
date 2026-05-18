@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
    <div>
        <div class="section-kicker">Librarian Ledger</div>
        <h1 class="section-title h1 mb-2">Feedback Dashboard</h1>
        <p class="small-muted mb-0">Review submissions, filter the queue, and archive completed records.</p>
    </div>
    <a href="{{ route('admin.feedback.reports') }}" class="btn btn-outline-primary">View Reports</a>
</div>

<div class="row g-3 mb-4 dashboard-stats">
    <div class="col-md-6 col-xl">
        <div class="card card-stat h-100"><div class="card-body"><div class="small-muted">Total</div><span class="stat-value">{{ $stats['total'] }}</span></div></div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="card card-stat stat-priority h-100"><div class="card-body"><div class="small-muted">New</div><span class="stat-value">{{ $stats['new'] }}</span><div class="stat-helper">Needs first review</div></div></div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="card card-stat stat-active h-100"><div class="card-body"><div class="small-muted">In Review</div><span class="stat-value">{{ $stats['in_review'] }}</span><div class="stat-helper">Awaiting response</div></div></div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="card card-stat h-100"><div class="card-body"><div class="small-muted">Resolved</div><span class="stat-value">{{ $stats['resolved'] }}</span></div></div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="card card-stat h-100"><div class="card-body"><div class="small-muted">Closed</div><span class="stat-value">{{ $stats['closed'] }}</span></div></div>
    </div>
</div>

@if (($stats['new'] ?? 0) > 0 || ($stats['in_review'] ?? 0) > 0)
    <div class="attention-strip mb-4">
        <div>
            <div class="attention-label">Needs Attention</div>
            <strong>{{ ($stats['new'] ?? 0) + ($stats['in_review'] ?? 0) }} active {{ (($stats['new'] ?? 0) + ($stats['in_review'] ?? 0)) === 1 ? 'item' : 'items' }}</strong>
            <span>{{ $stats['new'] ?? 0 }} new, {{ $stats['in_review'] ?? 0 }} in review</span>
        </div>
        <a href="{{ route('admin.feedback.index', ['status' => 'new']) }}" class="btn btn-sm btn-primary">View New</a>
    </div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <div class="section-kicker">Search Cabinet</div>
        <h2 class="section-title h4">Filter Feedback</h2>
        <form method="GET" action="{{ route('admin.feedback.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="q" class="form-label">Search</label>
                <input id="q" type="text" class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Ref, name, or keyword">
            </div>
            <div class="col-md-2">
                <label for="category" class="form-label">Category</label>
                <select id="category" name="category" class="form-select">
                    <option value="">All</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" {{ ($filters['category'] ?? '') === $category ? 'selected' : '' }}>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" {{ ($filters['status'] ?? '') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label">Date From</label>
                <input id="date_from" type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label">Date To</label>
                <input id="date_to" type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
            </div>
            <div class="col-md-1">
                <label for="sort" class="form-label">Sort</label>
                <select id="sort" name="sort" class="form-select">
                    <option value="latest" {{ ($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                    <option value="oldest" {{ ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="status" {{ ($filters['sort'] ?? '') === 'status' ? 'selected' : '' }}>Status</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Apply</button>
                <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-admin mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Reference</th>
                        <th>Submitted By</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($feedbacks as $feedback)
                    @php
                        $statusClass = match ($feedback->status) {
                            'new' => 'secondary',
                            'in_review' => 'warning',
                            'resolved' => 'success',
                            'closed' => 'dark',
                            default => 'secondary',
                        };
                    @endphp
                    <tr class="feedback-row feedback-row-{{ $feedback->status }}">
                        <td data-label="Reference">
                            <a href="{{ route('admin.feedback.show', $feedback) }}" class="reference-link">{{ $feedback->reference_number }}</a>
                        </td>
                        <td data-label="Submitted By">{{ $feedback->display_name }}</td>
                        <td data-label="Category">{{ $feedback->category }}</td>
                        <td data-label="Status">
                            <span class="badge text-bg-{{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $feedback->status)) }}</span>
                        </td>
                        <td data-label="Date">{{ $feedback->created_at->format('M d, Y') }}</td>
                        <td data-label="Actions">
                            <div class="table-actions">
                                <a href="{{ route('admin.feedback.show', $feedback) }}" class="btn btn-sm btn-outline-primary">View</a>
                                <form method="POST" action="{{ route('admin.feedback.destroy', $feedback) }}" onsubmit="return confirm('Archive this feedback?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 empty-state">No feedback found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($feedbacks->hasPages())
        <div class="card-footer bg-white">
            {{ $feedbacks->links() }}
        </div>
    @endif
</div>
@endsection
