<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Portal | Hear Your Feedback')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    @include('layouts.partials.turbo-drive')
    @include('layouts.partials.library-theme')
</head>
<body class="library-body">
@php
    $isDashboardRoute = request()->routeIs('admin.feedback.*')
        && !request()->routeIs('admin.feedback.reports')
        && !request()->routeIs('admin.feedback.trash');
@endphp
<nav class="navbar navbar-expand-lg library-navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand library-brand" href="{{ route('admin.feedback.index') }}">
            <img src="{{ asset('media/admin-icon.png') }}" alt="" class="brand-logo">
            <span class="brand-copy">
                <span class="brand-kicker">Hear Your Voice</span>
                <span class="brand-title">Archivist Desk</span>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a
                        class="nav-link {{ $isDashboardRoute ? 'is-active' : '' }}"
                        href="{{ route('admin.feedback.index') }}"
                        @if ($isDashboardRoute) aria-current="page" @endif
                    >
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('admin.feedback.reports') ? 'is-active' : '' }}"
                        href="{{ route('admin.feedback.reports') }}"
                        @if (request()->routeIs('admin.feedback.reports')) aria-current="page" @endif
                    >
                        Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('admin.feedback.trash') ? 'is-active' : '' }}"
                        href="{{ route('admin.feedback.trash') }}"
                        @if (request()->routeIs('admin.feedback.trash')) aria-current="page" @endif
                    >
                        Archive
                    </a>
                </li>
                <li class="nav-item"><span class="nav-note">Librarian Workspace</span></li>
                <li class="nav-item ms-lg-2 text-white-50 small">
                    {{ auth()->user()?->email }}
                </li>
                <li class="nav-item ms-lg-2">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4 py-lg-5">
    <div class="container page-shell">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@yield('scripts')
</body>
</html>
