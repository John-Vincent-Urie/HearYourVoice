@extends('layouts.admin')

@section('title', 'Feedback Reports')

@section('content')
@php
    $hasCategoryData = $categorySummary->isNotEmpty();
    $hasMonthlyData = collect($monthlyTotals)->sum() > 0;
@endphp

<div class="d-flex justify-content-between align-items-end mb-4 gap-3">
    <div>
        <div class="section-kicker">Library Analytics</div>
        <h1 class="section-title h1 mb-2">Feedback Reports</h1>
        <p class="small-muted mb-0">Track volume, trends, and category totals.</p>
    </div>
    <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="section-kicker">Report Controls</div>
        <h2 class="section-title h4">Choose Date Range</h2>
        <form method="GET" action="{{ route('admin.feedback.reports') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="year" class="form-label">Year</label>
                <input type="number" min="2000" max="2100" class="form-control" id="year" name="year" value="{{ $selectedYear }}">
            </div>
            <div class="col-md-3">
                <label for="date_from" class="form-label">Date From</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">Date To</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ $dateTo }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Generate</button>
                <a href="{{ route('admin.feedback.reports') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat h-100">
            <div class="card-body">
                <div class="small-muted">Total in Selected Range</div>
                <span class="stat-value">{{ $totalInRange }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="section-kicker">Distribution</div>
                <h2 class="section-title h4">By Category</h2>
                @if ($hasCategoryData)
                    <canvas id="categoryChart" height="220"></canvas>
                @else
                    <div class="chart-empty empty-state">No category data found for the selected range.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="section-kicker">Trend Line</div>
                <h2 class="section-title h4">Monthly Trend ({{ $selectedYear }})</h2>
                @if ($hasMonthlyData)
                    <canvas id="monthlyChart" height="220"></canvas>
                @else
                    <div class="chart-empty empty-state">No submissions found in {{ $selectedYear }} for the selected range.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="section-kicker">Summary Table</div>
                <h2 class="section-title h4">Category Summary</h2>
                <div class="table-responsive">
                    <table class="table table-sm table-admin">
                        <thead><tr><th>Category</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        @forelse ($categorySummary as $item)
                            <tr>
                                <td data-label="Category">{{ $item->category }}</td>
                                <td data-label="Total" class="text-end">{{ $item->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center empty-state">No data found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="section-kicker">Historical View</div>
                <h2 class="section-title h4">Yearly Summary</h2>
                <div class="table-responsive">
                    <table class="table table-sm table-admin">
                        <thead><tr><th>Year</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        @forelse ($yearlySummary as $item)
                            <tr>
                                <td data-label="Year">{{ $item->year_number }}</td>
                                <td data-label="Total" class="text-end">{{ $item->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center empty-state">No data found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (() => {
        const categoryLabels = @json($categorySummary->pluck('category')->values());
        const categoryTotals = @json($categorySummary->pluck('total')->values());

        const monthlyLabels = @json($monthlyLabels);
        const monthlyTotals = @json($monthlyTotals);

        const showChartFallback = (canvas, message) => {
            if (!canvas) {
                return;
            }

            const fallback = document.createElement('div');
            fallback.className = 'chart-empty empty-state';
            fallback.textContent = message;
            canvas.replaceWith(fallback);
        };

        const renderCharts = () => {
            if (!window.Chart) {
                return false;
            }

            Chart.defaults.color = '#6c5844';
            Chart.defaults.borderColor = 'rgba(97, 70, 43, 0.12)';

            const categoryCanvas = document.getElementById('categoryChart');
            const monthlyCanvas = document.getElementById('monthlyChart');

            if (categoryCanvas && !categoryCanvas.dataset.chartRendered) {
                categoryCanvas.dataset.chartRendered = 'true';
                new Chart(categoryCanvas, {
                    type: 'pie',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            data: categoryTotals,
                            backgroundColor: ['#7b5638', '#56674f', '#b68a4d', '#74443c', '#8d6a48']
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                labels: {
                                    boxWidth: 14,
                                    usePointStyle: true,
                                }
                            }
                        }
                    }
                });
            }

            if (monthlyCanvas && !monthlyCanvas.dataset.chartRendered) {
                monthlyCanvas.dataset.chartRendered = 'true';
                new Chart(monthlyCanvas, {
                    type: 'bar',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Submissions',
                            data: monthlyTotals,
                            backgroundColor: '#7b5638',
                            borderRadius: 10,
                            maxBarThickness: 40
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            return true;
        };

        let attempts = 0;
        const waitForCharts = () => {
            attempts++;

            if (renderCharts()) {
                return;
            }

            if (attempts < 10) {
                window.setTimeout(waitForCharts, 150);
                return;
            }

            showChartFallback(document.getElementById('categoryChart'), 'Charts could not load. Please check your internet connection or CDN access.');
            showChartFallback(document.getElementById('monthlyChart'), 'Charts could not load. Please check your internet connection or CDN access.');
        };

        waitForCharts();
    })();
</script>
@endsection
