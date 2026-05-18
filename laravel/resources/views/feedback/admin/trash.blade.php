@extends('layouts.admin')

@section('title', 'Archived Feedback')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4 gap-3">
    <div>
        <div class="section-kicker">Archive Stacks</div>
        <h1 class="section-title h1 mb-2">Archived Feedback</h1>
        <p class="small-muted mb-0">Restore records back to the active desk or permanently remove them from the catalog.</p>
    </div>
    <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-admin mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Reference</th>
                        <th>Category</th>
                        <th>Deleted At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($feedbacks as $feedback)
                    <tr>
                        <td data-label="Reference"><span class="reference-link">{{ $feedback->reference_number }}</span></td>
                        <td data-label="Category">{{ $feedback->category }}</td>
                        <td data-label="Deleted At">{{ $feedback->deleted_at?->format('M d, Y h:i A') }}</td>
                        <td data-label="Actions">
                            <div class="table-actions">
                                <form method="POST" action="{{ route('admin.feedback.restore', $feedback->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                </form>
                                <form method="POST" action="{{ route('admin.feedback.force-delete', $feedback->id) }}" onsubmit="return confirm('Permanently delete this feedback?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete Permanently</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 empty-state">No archived feedback records.</td>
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
