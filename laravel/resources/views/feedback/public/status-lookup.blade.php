@extends('layouts.user')

@section('title', 'Check Feedback Status')

@section('content')
<div class="row g-4 align-items-stretch justify-content-center">
    <div class="col-lg-5">
        <section class="catalog-hero h-100 p-4 p-md-5">
            <div class="eyebrow">Response Desk</div>
            <h1 class="display-6 catalog-title">Check your feedback status.</h1>
            <p class="catalog-copy mb-4">Use the reference number and access code from your submission receipt to see status updates and library responses.</p>

            <div class="bookplate">
                <span class="bookplate-label">Privacy</span>
                <strong>Your access code protects the response</strong>
                <span>Only someone with both details can open this status page.</span>
            </div>
        </section>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body p-4 p-md-5">
                <div class="section-kicker">Lookup</div>
                <h2 class="section-title h2">Find My Feedback</h2>
                <p class="small-muted mb-4">Enter the details from your thank-you page or private edit link.</p>

                <form method="POST" action="{{ route('user.feedback.status.lookup.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="reference_number" class="form-label">Reference Number</label>
                        <input type="text" class="form-control" id="reference_number" name="reference_number" value="{{ old('reference_number') }}" placeholder="HYF-20260515-ABC123" required>
                    </div>

                    <div class="mb-4">
                        <label for="access_code" class="form-label">Access Code</label>
                        <input type="text" class="form-control" id="access_code" name="access_code" placeholder="Access code from your receipt" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Check Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
