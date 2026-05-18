@extends('layouts.admin-auth')

@section('title', 'Admin Login')

@section('content')
<div class="card login-card">
    <div class="row g-0">
        <div class="col-lg-5">
            <div class="login-aside">
                <img src="{{ asset('media/admin-icon.png') }}" alt="" class="login-logo mb-4">
                <div class="eyebrow">Archivist Access</div>
                <h1 class="display-6 catalog-title">Review feedback clearly.</h1>
                <p class="catalog-copy mb-4">Sign in to manage submissions, update statuses, and respond to patrons.</p>

                <div class="login-moodboard">
                    <div class="mood-card mood-card-feature">
                        <span class="mood-label">Today At The Desk</span>
                        <strong>Feedback ready for review</strong>
                        <p>Open the dashboard to sort, respond, and archive completed records.</p>
                    </div>

                    <div class="mood-grid">
                        <div class="mood-chip">
                            <span>Queue</span>
                            <strong>New items</strong>
                        </div>
                        <div class="mood-chip">
                            <span>Status</span>
                            <strong>In review</strong>
                        </div>
                        <div class="mood-chip">
                            <span>Archive</span>
                            <strong>Resolved</strong>
                        </div>
                    </div>

                    <div class="mood-quote">
                        Clear records make every response easier to follow.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="login-pane">
                <div class="section-kicker">Staff Sign-In</div>
                <h2 class="section-title h2">Admin Login</h2>
                <p class="small-muted mb-4">Use your administrator account to manage feedback submissions.</p>

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" id="remember" name="remember" value="1" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" class="form-check-label">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Login as Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
