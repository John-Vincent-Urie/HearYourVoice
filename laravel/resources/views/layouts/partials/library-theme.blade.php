<style>
    :root {
        --library-ink: #2d2218;
        --library-muted: #6c5844;
        --library-paper: #f6eddc;
        --library-paper-soft: #fbf7ef;
        --library-paper-deep: #ead9b6;
        --library-border: rgba(97, 70, 43, 0.18);
        --library-oak: #7b5638;
        --library-walnut: #4b3527;
        --library-brass: #b68a4d;
        --library-forest: #56674f;
        --library-ink-blue: #28465a;
        --library-burgundy: #74443c;
        --library-shadow: 0 12px 30px rgba(55, 36, 20, 0.1);
        --library-sans: "Instrument Sans", "Segoe UI", system-ui, -apple-system, sans-serif;
        --library-serif: "Baskerville Old Face", "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    body.library-body {
        min-height: 100vh;
        background: linear-gradient(180deg, #f8f1e2 0%, #efe1c5 100%);
        color: var(--library-ink);
        font-family: var(--library-sans);
        position: relative;
    }

    body.library-body::before {
        content: "";
        position: fixed;
        inset: 0;
        pointer-events: none;
        background:
            linear-gradient(90deg, rgba(123, 86, 56, 0.06) 0, rgba(123, 86, 56, 0.06) 1px, transparent 1px, transparent 52px),
            linear-gradient(180deg, rgba(255, 255, 255, 0.28), transparent 35%);
        opacity: 0.35;
    }

    body.library-body::after {
        content: "";
        position: fixed;
        inset: 0;
        pointer-events: none;
        box-shadow: inset 0 0 90px rgba(64, 41, 22, 0.12);
    }

    .turbo-progress-bar {
        height: 3px;
        background: linear-gradient(90deg, var(--library-brass), var(--library-ink-blue));
    }

    a {
        color: var(--library-walnut);
        text-decoration-color: rgba(75, 53, 39, 0.35);
    }

    a:hover {
        color: #2a1d13;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .navbar-brand,
    .brand-title {
        font-family: var(--library-serif);
    }

    .page-shell {
        position: relative;
        z-index: 1;
    }

    .library-navbar.navbar {
        background: linear-gradient(135deg, rgba(47, 31, 21, 0.98), rgba(74, 51, 37, 0.96));
        border-bottom: 1px solid rgba(234, 217, 182, 0.28);
        box-shadow: 0 14px 30px rgba(33, 20, 12, 0.22);
    }

    .library-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        line-height: 1.05;
        color: #f8f0df !important;
    }

    .brand-logo {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        object-fit: cover;
        background: rgba(248, 240, 223, 0.16);
        box-shadow: 0 8px 18px rgba(22, 12, 7, 0.22);
    }

    .brand-copy {
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
    }

    .brand-kicker {
        font-family: var(--library-sans);
        font-size: 0.7rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: rgba(248, 240, 223, 0.72);
    }

    .brand-title {
        font-size: 1.4rem;
        letter-spacing: 0.04em;
    }

    .nav-note {
        font-size: 0.74rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(248, 240, 223, 0.64);
    }

    .library-navbar .nav-link {
        color: rgba(251, 246, 234, 0.86) !important;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        font-size: 0.78rem;
        position: relative;
        padding-bottom: 0.55rem;
    }

    .library-navbar .nav-link::after {
        content: "";
        position: absolute;
        left: 0.45rem;
        right: 0.45rem;
        bottom: 0.1rem;
        height: 2px;
        border-radius: 999px;
        background: linear-gradient(90deg, rgba(248, 240, 223, 0.25), rgba(182, 138, 77, 0.92));
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.2s ease;
    }

    .library-navbar .nav-link:hover,
    .library-navbar .nav-link:focus {
        color: #fff9ef !important;
    }

    .library-navbar .nav-link:hover::after,
    .library-navbar .nav-link:focus::after,
    .library-navbar .nav-link.is-active::after {
        transform: scaleX(1);
    }

    .library-navbar .nav-link.is-active {
        color: #fff9ef !important;
    }

    .library-navbar .navbar-toggler {
        border-color: rgba(248, 240, 223, 0.3);
    }

    .small-muted {
        color: var(--library-muted);
        font-size: 0.9rem;
    }

    .card {
        background: rgba(251, 247, 239, 0.98);
        border: 1px solid var(--library-border) !important;
        border-radius: 16px;
        box-shadow: var(--library-shadow);
        overflow: hidden;
        position: relative;
    }

    .card::before {
        display: none;
    }

    .card .card-body,
    .card .card-footer {
        position: relative;
        z-index: 1;
    }

    .card-footer {
        background: rgba(255, 251, 243, 0.72) !important;
        border-top: 1px solid rgba(97, 70, 43, 0.08);
    }

    .alert {
        border: 1px solid rgba(97, 70, 43, 0.14);
        border-radius: 14px;
        box-shadow: 0 10px 25px rgba(55, 36, 20, 0.08);
    }

    .alert-success {
        background: rgba(86, 103, 79, 0.14);
        color: #32402d;
    }

    .alert-danger {
        background: rgba(116, 68, 60, 0.12);
        color: #5e312b;
    }

    .alert-info {
        background: rgba(182, 138, 77, 0.13);
        color: #5a4321;
    }

    .catalog-hero,
    .login-aside {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        background:
            linear-gradient(155deg, rgba(38, 24, 16, 0.18), transparent 40%),
            linear-gradient(135deg, #4d3628 0%, #5d4b35 52%, #56674f 100%);
        color: #f7efdd;
        box-shadow: 0 18px 40px rgba(31, 18, 11, 0.22);
    }

    .catalog-hero::before,
    .login-aside::before {
        content: "";
        position: absolute;
        inset: 14px;
        border: 1px solid rgba(247, 239, 221, 0.24);
        border-radius: 14px;
        pointer-events: none;
    }

    .catalog-hero::after,
    .login-aside::after {
        display: none;
    }

    .catalog-hero > *,
    .login-aside > * {
        position: relative;
        z-index: 1;
    }

    .eyebrow,
    .section-kicker,
    .bookplate-label {
        display: inline-block;
        font-size: 0.74rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .eyebrow,
    .section-kicker {
        color: var(--library-brass);
        margin-bottom: 0.85rem;
    }

    .catalog-title,
    .section-title {
        margin-bottom: 1rem;
    }

    .catalog-copy {
        color: rgba(247, 239, 221, 0.84);
        font-size: 1rem;
        line-height: 1.6;
        max-width: 34rem;
    }

    .bookplate,
    .shelf-note,
    .note-band,
    .reference-card,
    .message-panel {
        border-radius: 14px;
    }

    .bookplate {
        background: rgba(248, 240, 223, 0.12);
        border: 1px solid rgba(248, 240, 223, 0.16);
        padding: 1rem 1.15rem;
    }

    .bookplate-label {
        color: rgba(248, 240, 223, 0.62);
        margin-bottom: 0.4rem;
    }

    .bookplate strong {
        display: block;
        margin-bottom: 0.35rem;
        font-size: 1.05rem;
        letter-spacing: 0.02em;
    }

    .bookplate span {
        color: rgba(248, 240, 223, 0.78);
        font-size: 0.94rem;
        line-height: 1.6;
    }

    .library-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .library-list li {
        position: relative;
        padding-left: 1.1rem;
        margin-bottom: 0.7rem;
        color: rgba(247, 239, 221, 0.82);
    }

    .library-list li:last-child {
        margin-bottom: 0;
    }

    .library-list li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0.55rem;
        width: 0.42rem;
        height: 0.42rem;
        border-radius: 50%;
        background: var(--library-brass);
    }

    .note-band,
    .shelf-note {
        background: rgba(75, 53, 39, 0.05);
        border: 1px dashed rgba(97, 70, 43, 0.24);
        padding: 1rem 1.15rem;
    }

    .note-band strong,
    .shelf-note strong {
        display: block;
        font-size: 0.92rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
        color: var(--library-walnut);
    }

    .note-band p,
    .shelf-note p,
    .shelf-note li {
        color: var(--library-muted);
        margin-bottom: 0;
    }

    .catalog-hero .shelf-note {
        background: rgba(248, 240, 223, 0.08);
        border-color: rgba(248, 240, 223, 0.16);
    }

    .catalog-hero .shelf-note strong {
        color: #f7efdd;
    }

    .catalog-hero .shelf-note p,
    .catalog-hero .shelf-note li {
        color: rgba(247, 239, 221, 0.84);
    }

    .reference-card {
        padding: 1.3rem 1.4rem;
        background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.65), rgba(241, 228, 201, 0.95)),
            linear-gradient(135deg, rgba(182, 138, 77, 0.08), transparent 70%);
        border: 1px solid rgba(97, 70, 43, 0.14);
    }

    .reference-label {
        font-size: 0.72rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--library-muted);
    }

    .reference-value {
        display: block;
        font-size: clamp(1.5rem, 4vw, 2.4rem);
        letter-spacing: 0.06em;
        color: var(--library-walnut);
        margin: 0.45rem 0;
        overflow-wrap: anywhere;
    }

    .reference-meta {
        color: var(--library-muted);
        font-size: 0.94rem;
    }

    .message-panel {
        padding: 1rem 1.15rem;
        border: 1px solid rgba(97, 70, 43, 0.14);
        background: rgba(255, 251, 243, 0.72);
        color: var(--library-ink);
        line-height: 1.7;
        white-space: pre-line;
    }

    .stat-card,
    .card-stat {
        background: rgba(255, 251, 243, 0.95);
        border-radius: 14px;
        border: 1px solid var(--library-border);
        box-shadow: var(--library-shadow);
        overflow: hidden;
        position: relative;
    }

    .card-stat {
        border-left: 4px solid rgba(97, 70, 43, 0.14) !important;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .card-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(55, 36, 20, 0.13);
    }

    .stat-priority {
        border-left-color: var(--library-burgundy) !important;
        background: linear-gradient(180deg, rgba(255, 251, 243, 0.98), rgba(250, 238, 229, 0.96));
    }

    .stat-active {
        border-left-color: var(--library-brass) !important;
        background: linear-gradient(180deg, rgba(255, 251, 243, 0.98), rgba(249, 242, 224, 0.96));
    }

    .stat-priority .stat-value {
        color: var(--library-burgundy);
    }

    .stat-active .stat-value {
        color: #8a6128;
    }

    .stat-helper {
        color: var(--library-muted);
        font-size: 0.82rem;
        margin-top: 0.45rem;
    }

    .stat-value {
        display: block;
        font-size: 2rem;
        color: var(--library-walnut);
        line-height: 1;
    }

    .stat-card .small-muted,
    .card-stat .small-muted {
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-size: 0.72rem;
    }

    .attention-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.15rem;
        border: 1px solid rgba(116, 68, 60, 0.18);
        border-left: 4px solid var(--library-burgundy);
        border-radius: 14px;
        background: rgba(255, 248, 238, 0.86);
        box-shadow: var(--library-shadow);
    }

    .attention-strip strong {
        display: block;
        color: var(--library-ink);
        font-size: 1.05rem;
    }

    .attention-strip span {
        color: var(--library-muted);
        font-size: 0.9rem;
    }

    .attention-label {
        color: var(--library-burgundy);
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .table {
        --bs-table-bg: transparent;
        --bs-table-color: var(--library-ink);
        --bs-table-hover-bg: rgba(40, 70, 90, 0.06);
        margin-bottom: 0;
    }

    .table > :not(caption) > * > * {
        padding: 0.95rem 1.1rem;
        border-bottom-color: rgba(97, 70, 43, 0.1);
    }

    .table thead th,
    .table-light th {
        background: rgba(97, 70, 43, 0.06) !important;
        color: var(--library-muted);
        font-size: 0.74rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        border-bottom-color: rgba(97, 70, 43, 0.12);
        white-space: nowrap;
    }

    .table-responsive {
        border-radius: 14px;
    }

    .table-admin tbody tr {
        position: relative;
    }

    .table-admin tbody tr:hover {
        box-shadow: inset 4px 0 0 rgba(40, 70, 90, 0.35);
    }

    .feedback-row-new {
        box-shadow: inset 4px 0 0 var(--library-burgundy);
    }

    .feedback-row-new .badge {
        background-color: var(--library-burgundy) !important;
        color: #fffaf1 !important;
    }

    .feedback-row-in_review {
        box-shadow: inset 4px 0 0 var(--library-brass);
    }

    .reference-link {
        color: var(--library-ink-blue);
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .reference-link:hover,
    .reference-link:focus {
        color: #173348;
        text-decoration: underline;
        text-underline-offset: 0.18em;
    }

    .table-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        white-space: nowrap;
    }

    .badge {
        border-radius: 999px;
        padding: 0.52em 0.8em;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.08);
    }

    .text-bg-secondary {
        background-color: #93806d !important;
        color: #fffaf1 !important;
    }

    .text-bg-warning {
        background-color: #d2a458 !important;
        color: #2d2218 !important;
    }

    .text-bg-success {
        background-color: #5d7155 !important;
        color: #fffaf1 !important;
    }

    .text-bg-dark {
        background-color: #4b3527 !important;
        color: #fff7ea !important;
    }

    .form-label {
        font-size: 0.76rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--library-muted);
        margin-bottom: 0.6rem;
        font-weight: 700;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        border: 1px solid rgba(97, 70, 43, 0.18);
        background: rgba(255, 252, 246, 0.96);
        color: var(--library-ink);
        padding: 0.78rem 0.9rem;
        box-shadow: inset 0 1px 1px rgba(55, 36, 20, 0.04);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: rgba(182, 138, 77, 0.62);
        box-shadow: 0 0 0 0.2rem rgba(182, 138, 77, 0.15);
        background: #fffefb;
    }

    .form-check-input {
        border-color: rgba(97, 70, 43, 0.24);
    }

    .form-check-input:checked {
        background-color: var(--library-walnut);
        border-color: var(--library-walnut);
    }

    .form-check-label {
        color: var(--library-muted);
    }

    .btn {
        border-radius: 999px;
        padding: 0.68rem 1.12rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-size: 0.78rem;
        font-weight: 700;
        border-width: 1px;
    }

    .btn-primary,
    .btn-dark {
        background: linear-gradient(135deg, var(--library-ink-blue), var(--library-walnut));
        border-color: rgba(40, 70, 90, 0.9);
        color: #fff7ea;
    }

    .btn-primary:hover,
    .btn-primary:focus,
    .btn-dark:hover,
    .btn-dark:focus {
        background: linear-gradient(135deg, #32576f, #533a2a);
        border-color: #32576f;
        color: #fffdf7;
    }

    .btn-outline-primary,
    .btn-outline-secondary {
        border-color: rgba(97, 70, 43, 0.24);
        color: var(--library-walnut);
        background: rgba(255, 251, 243, 0.56);
    }

    .btn-outline-primary:hover,
    .btn-outline-secondary:hover,
    .btn-outline-primary:focus,
    .btn-outline-secondary:focus {
        background: rgba(75, 53, 39, 0.08);
        border-color: rgba(97, 70, 43, 0.34);
        color: #2a1d13;
    }

    .btn-outline-success {
        border-color: rgba(86, 103, 79, 0.35);
        color: var(--library-forest);
        background: rgba(255, 251, 243, 0.56);
    }

    .btn-outline-success:hover,
    .btn-outline-success:focus {
        background: rgba(86, 103, 79, 0.08);
        color: #40513a;
        border-color: rgba(86, 103, 79, 0.48);
    }

    .btn-outline-danger {
        border-color: rgba(116, 68, 60, 0.38);
        color: var(--library-burgundy);
        background: rgba(255, 251, 243, 0.56);
    }

    .btn-outline-danger:hover,
    .btn-outline-danger:focus {
        background: rgba(116, 68, 60, 0.09);
        color: #5e312b;
        border-color: rgba(116, 68, 60, 0.5);
    }

    .page-link {
        border: 1px solid rgba(97, 70, 43, 0.16);
        color: var(--library-walnut);
        background: rgba(255, 251, 243, 0.82);
        border-radius: 999px !important;
        margin: 0 0.18rem;
        min-width: 2.5rem;
        text-align: center;
    }

    .page-item.active .page-link {
        color: #fff7ea;
        border-color: rgba(75, 53, 39, 0.9);
        background: linear-gradient(135deg, var(--library-oak), var(--library-walnut));
    }

    .empty-state {
        color: var(--library-muted);
        letter-spacing: 0.04em;
    }

    .chart-empty {
        display: grid;
        min-height: 220px;
        place-items: center;
        text-align: center;
    }

    .auth-wrap {
        min-height: 100vh;
    }

    .auth-stage {
        max-width: 920px;
    }

    .login-aside,
    .login-pane {
        height: 100%;
    }

    .login-aside {
        padding: clamp(2rem, 4vw, 3rem);
    }

    .login-logo {
        width: 68px;
        height: 68px;
        border-radius: 18px;
        object-fit: cover;
        background: rgba(248, 240, 223, 0.16);
        box-shadow: 0 14px 28px rgba(22, 12, 7, 0.24);
    }

    .login-pane {
        padding: clamp(2rem, 4vw, 3rem);
    }

    .login-aside p,
    .login-aside li {
        color: rgba(247, 239, 221, 0.82);
    }

    .login-moodboard {
        display: grid;
        gap: 1rem;
        margin-top: 1.25rem;
    }

    .mood-card,
    .mood-chip,
    .mood-quote {
        border-radius: 22px;
        border: 1px solid rgba(248, 240, 223, 0.18);
        background: rgba(248, 240, 223, 0.09);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
    }

    .mood-card {
        padding: 1.15rem 1.2rem;
    }

    .mood-card strong,
    .mood-chip strong {
        display: block;
        color: #fff5e3;
        font-size: 1.15rem;
        margin-bottom: 0.35rem;
    }

    .mood-card p {
        color: rgba(247, 239, 221, 0.82);
        margin-bottom: 0;
        line-height: 1.65;
    }

    .mood-label,
    .mood-chip span {
        display: inline-block;
        margin-bottom: 0.45rem;
        font-size: 0.72rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: rgba(248, 240, 223, 0.68);
    }

    .mood-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.8rem;
    }

    .mood-chip {
        padding: 1rem 0.95rem;
        min-height: 112px;
        background:
            linear-gradient(180deg, rgba(255, 248, 234, 0.12), rgba(248, 240, 223, 0.06)),
            rgba(248, 240, 223, 0.08);
    }

    .mood-chip strong {
        margin-bottom: 0;
        font-size: 1rem;
        line-height: 1.35;
    }

    .mood-quote {
        padding: 1rem 1.2rem;
        color: rgba(255, 245, 227, 0.88);
        font-style: italic;
        line-height: 1.7;
        background: rgba(255, 248, 234, 0.08);
    }

    .login-card .card-body {
        padding: 0;
    }

    @media (max-width: 991.98px) {
        .nav-note {
            display: none;
        }

        .catalog-hero,
        .login-aside {
            min-height: auto;
        }

        .login-pane {
            padding-top: 1rem;
        }

        .mood-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .brand-title {
            font-size: 1.2rem;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
        }

        .card,
        .catalog-hero,
        .login-aside {
            border-radius: 16px;
        }

        .mood-grid {
            grid-template-columns: 1fr;
        }

        .attention-strip {
            align-items: flex-start;
            flex-direction: column;
        }

        .attention-strip .btn {
            width: 100%;
        }

        .table-admin {
            border-collapse: separate;
            border-spacing: 0 0.85rem;
        }

        .table-admin thead {
            display: none;
        }

        .table-admin tbody,
        .table-admin tr,
        .table-admin td {
            display: block;
            width: 100%;
        }

        .table-admin tbody tr {
            border: 1px solid rgba(97, 70, 43, 0.14);
            border-radius: 14px;
            background: rgba(255, 251, 243, 0.86);
            box-shadow: var(--library-shadow);
            overflow: hidden;
        }

        .table-admin tbody tr:hover {
            box-shadow: var(--library-shadow);
        }

        .table-admin > :not(caption) > * > * {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.8rem 1rem;
            border-bottom: 1px solid rgba(97, 70, 43, 0.08);
            text-align: right;
        }

        .table-admin td::before {
            content: attr(data-label);
            color: var(--library-muted);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-align: left;
            text-transform: uppercase;
        }

        .table-admin td.empty-state {
            justify-content: center;
            text-align: center;
        }

        .table-admin td.empty-state::before {
            display: none;
        }

        .table-admin td:last-child {
            border-bottom: 0;
        }

        .table-actions {
            flex-wrap: wrap;
            justify-content: flex-end;
            white-space: normal;
        }

        .table-actions .btn {
            padding-inline: 0.95rem;
        }
    }
</style>
