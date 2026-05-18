<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function create(): View
    {
        return view('feedback.public.create', [
            'categories' => Feedback::CATEGORIES,
        ]);
    }

    public function statusLookup(): View
    {
        return view('feedback.public.status-lookup');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'is_anonymous' => ['nullable', 'boolean'],
            'category' => ['required', Rule::in(Feedback::CATEGORIES)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);

        $feedback = Feedback::create([
            'name' => $isAnonymous ? null : ($validated['name'] ?? null),
            'is_anonymous' => $isAnonymous,
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return redirect()->route('user.feedback.thank-you', [
            'reference' => $feedback->reference_number,
            'token' => $feedback->edit_token,
        ]);
    }

    public function thankYou(Request $request, string $reference): View
    {
        $feedback = Feedback::where('reference_number', $reference)->firstOrFail();

        return view('feedback.public.thank-you', [
            'feedback' => $feedback,
            'token' => $request->query('token'),
        ]);
    }

    public function edit(string $reference, string $token): View
    {
        $feedback = $this->findEditableFeedback($reference, $token);

        return view('feedback.public.edit', [
            'feedback' => $feedback,
            'categories' => Feedback::CATEGORIES,
        ]);
    }

    public function lookupStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reference_number' => ['required', 'string', 'max:80'],
            'access_code' => ['required', 'string', 'max:80'],
        ]);

        $feedback = Feedback::query()
            ->where('reference_number', strtoupper(trim($validated['reference_number'])))
            ->where('edit_token', strtoupper(trim($validated['access_code'])))
            ->first();

        if (! $feedback) {
            return back()
                ->withInput($request->only('reference_number'))
                ->withErrors([
                    'reference_number' => 'We could not find feedback with that reference number and access code.',
                ]);
        }

        return redirect()->route('user.feedback.status.show', [
            'reference' => $feedback->reference_number,
            'token' => $feedback->edit_token,
        ]);
    }

    public function showStatus(string $reference, string $token): View
    {
        $feedback = $this->findEditableFeedback($reference, $token);

        return view('feedback.public.status', [
            'feedback' => $feedback,
            'token' => $token,
        ]);
    }

    public function update(Request $request, string $reference, string $token): RedirectResponse
    {
        $feedback = $this->findEditableFeedback($reference, $token);

        if ($feedback->status === 'closed') {
            return back()->withErrors([
                'status' => 'This feedback is already closed and can no longer be edited.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'is_anonymous' => ['nullable', 'boolean'],
            'category' => ['required', Rule::in(Feedback::CATEGORIES)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);

        $feedback->update([
            'name' => $isAnonymous ? null : ($validated['name'] ?? null),
            'is_anonymous' => $isAnonymous,
            'category' => $validated['category'],
            'message' => $validated['message'],
        ]);

        return redirect()->route('user.feedback.edit', [
            'reference' => $feedback->reference_number,
            'token' => $feedback->edit_token,
        ])->with('success', 'Your feedback has been updated.');
    }

    public function adminIndex(Request $request): View
    {
        $feedbacks = $this->filteredFeedbackQuery($request)
            ->paginate(10)
            ->withQueryString();

        return view('feedback.admin.index', [
            'feedbacks' => $feedbacks,
            'categories' => Feedback::CATEGORIES,
            'statuses' => Feedback::STATUSES,
            'filters' => $request->only(['q', 'category', 'status', 'date_from', 'date_to', 'sort']),
            'stats' => [
                'total' => Feedback::count(),
                'new' => Feedback::where('status', 'new')->count(),
                'in_review' => Feedback::where('status', 'in_review')->count(),
                'resolved' => Feedback::where('status', 'resolved')->count(),
                'closed' => Feedback::where('status', 'closed')->count(),
            ],
        ]);
    }

    public function adminShow(Feedback $feedback): View
    {
        return view('feedback.admin.show', [
            'feedback' => $feedback,
            'statuses' => Feedback::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Feedback $feedback): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Feedback::STATUSES)],
            'admin_response' => ['nullable', 'string', 'max:2000'],
        ]);

        $feedback->update([
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
        ]);

        return back()->with('success', 'Feedback status has been updated.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback archived successfully.');
    }

    public function trash(): View
    {
        return view('feedback.admin.trash', [
            'feedbacks' => Feedback::onlyTrashed()
                ->latest('deleted_at')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function restore(int $id): RedirectResponse
    {
        $feedback = Feedback::onlyTrashed()->findOrFail($id);
        $feedback->restore();

        return redirect()->route('admin.feedback.trash')
            ->with('success', 'Feedback restored successfully.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $feedback = Feedback::onlyTrashed()->findOrFail($id);
        $feedback->forceDelete();

        return redirect()->route('admin.feedback.trash')
            ->with('success', 'Feedback permanently deleted.');
    }

    public function reports(Request $request): View
    {
        $selectedYear = (int) $request->input('year', now()->year);
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $filtered = Feedback::query();

        if ($dateFrom) {
            $filtered->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $filtered->whereDate('created_at', '<=', $dateTo);
        }

        $categorySummary = (clone $filtered)
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $monthlyRaw = Feedback::query()
            ->when($dateFrom, fn (Builder $query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn (Builder $query) => $query->whereDate('created_at', '<=', $dateTo))
            ->whereYear('created_at', $selectedYear)
            ->selectRaw('MONTH(created_at) as month_number, COUNT(*) as total')
            ->groupBy('month_number')
            ->pluck('total', 'month_number');

        $monthlyLabels = [];
        $monthlyTotals = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyLabels[] = Carbon::createFromDate(2000, $month, 1)->format('M');
            $monthlyTotals[] = (int) ($monthlyRaw[$month] ?? 0);
        }

        $yearlySummary = Feedback::query()
            ->selectRaw('YEAR(created_at) as year_number, COUNT(*) as total')
            ->groupBy('year_number')
            ->orderByDesc('year_number')
            ->limit(10)
            ->get();

        return view('feedback.admin.reports', [
            'selectedYear' => $selectedYear,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'categorySummary' => $categorySummary,
            'monthlyLabels' => $monthlyLabels,
            'monthlyTotals' => $monthlyTotals,
            'yearlySummary' => $yearlySummary,
            'totalInRange' => (clone $filtered)->count(),
        ]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $feedbacks = $this->filteredFeedbackQuery($request)
            ->paginate(15)
            ->withQueryString();

        return response()->json($feedbacks);
    }

    private function filteredFeedbackQuery(Request $request): Builder
    {
        $query = Feedback::query();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('reference_number', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%')
                    ->orWhere('message', 'like', '%' . $search . '%');
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $sort = $request->input('sort', 'latest');

        if ($sort === 'oldest') {
            $query->orderBy('created_at');
        } elseif ($sort === 'status') {
            $query->orderBy('status')->latest();
        } else {
            $query->latest();
        }

        return $query;
    }

    private function findEditableFeedback(string $reference, string $token): Feedback
    {
        return Feedback::query()
            ->where('reference_number', $reference)
            ->where('edit_token', $token)
            ->firstOrFail();
    }
}
