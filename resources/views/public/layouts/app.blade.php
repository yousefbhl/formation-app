<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('meta_description', '')">
    @hasSection('canonical')<link rel="canonical" href="@yield('canonical')">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy:       #050d1f;
            --navy-2:     #0a1628;
            --navy-3:     #0f2044;
            --blue:       #1a4fa8;
            --blue-light: #2563eb;
            --blue-glow:  rgba(26,79,168,.25);
            --maroon:     #6b1530;
            --maroon-2:   #4a0f22;
            --gold:       #c9a84c;
            --white:      #f0f4ff;
            --muted:      rgba(240,244,255,.5);
            --border:     rgba(255,255,255,.07);
            --card-bg:    rgba(255,255,255,.03);
            --radius:     14px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            color: var(--white);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 { font-family: 'Syne', sans-serif; }

        /* ─── NOISE TEXTURE ─── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
            opacity: .4;
        }

        /* ─── NAVBAR ─── */
        .navbar {
            background: rgba(5,13,31,.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--white) !important;
            letter-spacing: -.02em;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .navbar-brand .brand-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--blue), var(--maroon));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
        }

        .nav-link {
            font-weight: 500;
            color: var(--muted) !important;
            transition: color .2s;
            font-size: .9rem;
            letter-spacing: .01em;
        }

        .nav-link:hover, .nav-link.active-link { color: var(--white) !important; }

        .lang-pill {
            display: flex;
            gap: 2px;
            background: rgba(255,255,255,.06);
            border-radius: 50px;
            padding: 3px;
        }

        .lang-pill a {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            transition: all .2s;
        }

        .lang-pill a.active {
            background: var(--blue);
            color: #fff;
        }

        .btn-nav {
            background: var(--blue);
            color: #fff !important;
            border: none;
            border-radius: 50px;
            padding: .45rem 1.2rem;
            font-size: .85rem;
            font-weight: 600;
            transition: all .25s;
        }

        .btn-nav:hover { background: var(--blue-light); transform: translateY(-1px); }

        .btn-nav-outline {
            background: transparent;
            color: var(--muted) !important;
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: .45rem 1.2rem;
            font-size: .85rem;
            font-weight: 500;
            transition: all .25s;
        }

        .btn-nav-outline:hover { border-color: rgba(255,255,255,.2); color: var(--white) !important; }

        /* ─── HERO ─── */
        .hero {
            position: relative;
            padding: 7rem 0 5rem;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 50%, rgba(26,79,168,.15) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 80% 30%, rgba(107,21,48,.12) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 50% 100%, rgba(26,79,168,.08) 0%, transparent 70%);
        }

        .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: rgba(26,79,168,.15);
            border: 1px solid rgba(26,79,168,.3);
            border-radius: 50px;
            padding: .35rem 1rem;
            font-size: .8rem;
            color: #7aaeff;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -.03em;
            margin-bottom: 1.5rem;
        }

        .hero h1 .accent {
            background: linear-gradient(135deg, #7aaeff, #a78bfa, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            color: var(--muted);
            font-size: 1.1rem;
            line-height: 1.7;
            max-width: 520px;
            margin-bottom: 2.5rem;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--blue), var(--blue-light));
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: .85rem 2rem;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            transition: all .3s;
            box-shadow: 0 0 30px var(--blue-glow);
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 50px rgba(26,79,168,.4);
            color: #fff;
        }

        .btn-ghost {
            background: rgba(255,255,255,.05);
            color: var(--white);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: .85rem 2rem;
            font-weight: 500;
            font-size: 1rem;
            text-decoration: none;
            transition: all .3s;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,.09);
            color: var(--white);
            border-color: rgba(255,255,255,.15);
        }

        /* ─── STATS BAR ─── */
        .stats-bar {
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,.02);
            padding: 1.5rem 0;
        }

        .stat-item { text-align: center; }
        .stat-item .num {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #7aaeff, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-item .label { font-size: .8rem; color: var(--muted); margin-top: .2rem; }

        /* ─── SECTION HEADERS ─── */
        .section-label {
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: #7aaeff;
            margin-bottom: .75rem;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 800;
            letter-spacing: -.02em;
            line-height: 1.1;
        }

        /* ─── CARDS ─── */
        .formation-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: all .3s cubic-bezier(.4,0,.2,1);
            height: 100%;
        }

        .formation-card:hover {
            border-color: rgba(26,79,168,.4);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0,0,0,.4), 0 0 0 1px rgba(26,79,168,.2);
        }

        .formation-card .card-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .formation-card .card-img-placeholder {
            height: 200px;
            background: linear-gradient(135deg, var(--navy-3), var(--maroon-2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            opacity: .6;
        }

        .formation-card .card-body { padding: 1.5rem; }

        .category-tag {
            display: inline-block;
            background: rgba(26,79,168,.15);
            border: 1px solid rgba(26,79,168,.25);
            color: #7aaeff;
            border-radius: 50px;
            padding: .2rem .75rem;
            font-size: .75rem;
            font-weight: 600;
            margin-bottom: .75rem;
        }

        .card-title-custom {
            font-family: 'Syne', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: .5rem;
            line-height: 1.3;
        }

        .card-desc {
            font-size: .85rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
        }

        .card-price {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: #7aaeff;
        }

        .card-duration {
            font-size: .8rem;
            color: var(--muted);
        }

        .card-footer-custom {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border);
        }

        .btn-card {
            display: block;
            text-align: center;
            background: rgba(26,79,168,.15);
            border: 1px solid rgba(26,79,168,.3);
            color: #7aaeff;
            border-radius: 50px;
            padding: .6rem;
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all .25s;
        }

        .btn-card:hover {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
        }

        /* ─── CATEGORY CHIPS ─── */
        .category-chip {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            text-decoration: none;
            transition: all .3s;
            display: block;
        }

        .category-chip:hover {
            border-color: rgba(26,79,168,.4);
            background: rgba(26,79,168,.08);
            transform: translateY(-3px);
        }

        .category-chip .chip-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, rgba(26,79,168,.3), rgba(107,21,48,.3));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.3rem;
        }

        .category-chip h6 {
            font-family: 'Syne', sans-serif;
            font-size: .9rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: .25rem;
        }

        .category-chip small { color: var(--muted); font-size: .75rem; }

        /* ─── BLOG CARDS ─── */
        .blog-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            transition: all .3s;
            height: 100%;
        }

        .blog-card:hover {
            border-color: rgba(107,21,48,.4);
            transform: translateY(-3px);
        }

        .blog-tag {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #f472b6;
            margin-bottom: .5rem;
        }

        /* ─── ALERTS ─── */
        .alert-custom {
            background: rgba(26,79,168,.1);
            border: 1px solid rgba(26,79,168,.25);
            border-radius: var(--radius);
            color: var(--white);
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
        }

        .alert-custom.success {
            background: rgba(16,185,129,.1);
            border-color: rgba(16,185,129,.25);
        }

        .alert-custom.danger {
            background: rgba(239,68,68,.1);
            border-color: rgba(239,68,68,.25);
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--navy-2);
            border-top: 1px solid var(--border);
            padding: 4rem 0 2rem;
            margin-top: 5rem;
        }

        footer .brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--white);
        }

        footer p { color: var(--muted); font-size: .875rem; line-height: 1.7; }

        footer h6 {
            font-family: 'Syne', sans-serif;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 1rem;
        }

        footer a {
            color: var(--muted);
            text-decoration: none;
            font-size: .875rem;
            transition: color .2s;
            display: block;
            margin-bottom: .5rem;
        }

        footer a:hover { color: var(--white); }

        footer .footer-bottom {
            border-top: 1px solid var(--border);
            margin-top: 3rem;
            padding-top: 1.5rem;
            color: var(--muted);
            font-size: .8rem;
        }

        /* ─── DROPDOWN ─── */
        .dropdown-menu {
            background: var(--navy-2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: .5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        }

        .dropdown-item {
            color: var(--muted);
            border-radius: 8px;
            padding: .5rem .75rem;
            font-size: .875rem;
            transition: all .2s;
        }

        .dropdown-item:hover { background: rgba(255,255,255,.05); color: var(--white); }
        .dropdown-divider { border-color: var(--border); }

        /* ─── SECTIONS ─── */
        section { position: relative; z-index: 1; }

        .section-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 0;
        }

        /* ─── FORM INPUTS ─── */
        .form-control, .form-select {
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            color: var(--white);
            border-radius: 10px;
            padding: .6rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,.06);
            border-color: rgba(26,79,168,.5);
            color: var(--white);
            box-shadow: 0 0 0 3px rgba(26,79,168,.15);
        }

        .form-control::placeholder { color: var(--muted); }

        .form-select option { background: var(--navy-2); }

        /* ─── PAGINATION ─── */
        .pagination .page-link {
            background: var(--card-bg);
            border-color: var(--border);
            color: var(--muted);
            border-radius: 8px !important;
            margin: 0 2px;
        }

        .pagination .page-link:hover { background: rgba(26,79,168,.2); color: var(--white); border-color: rgba(26,79,168,.3); }
        .pagination .active .page-link { background: var(--blue); border-color: var(--blue); color: #fff; }

        /* ─── NAVBAR TOGGLER ─── */
        .navbar-toggler { border-color: var(--border); }
        .navbar-toggler-icon { filter: invert(1); }

        /* Breadcrumb */
        .breadcrumb-item a { color: var(--muted); text-decoration: none; }
        .breadcrumb-item.active { color: var(--white); }
        .breadcrumb-item + .breadcrumb-item::before { color: var(--muted); }

        /* Tables */
        .table { color: var(--white); }
        .table td, .table th { border-color: var(--border); }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-up { animation: fadeUp .6s ease forwards; }
        .fade-up-1 { animation-delay: .1s; opacity: 0; }
        .fade-up-2 { animation-delay: .2s; opacity: 0; }
        .fade-up-3 { animation-delay: .3s; opacity: 0; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('public.home', app()->getLocale()) }}">
            <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            FormaPro
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.formations.*') ? 'active-link' : '' }}"
                       href="{{ route('public.formations.index', app()->getLocale()) }}">
                        {{ app()->getLocale() === 'fr' ? 'Formations' : 'Trainings' }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.posts.*') ? 'active-link' : '' }}"
                       href="{{ route('public.posts.index', app()->getLocale()) }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('public.contact', app()->getLocale()) }}">Contact</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <div class="lang-pill">
                    <a href="{{ route('public.home', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">FR</a>
                    <a href="{{ route('public.home', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                </div>
                @auth
                    <div class="dropdown">
                        <button class="btn-nav-outline dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('public.my-enrollments', app()->getLocale()) }}">
                                <i class="bi bi-journal-check me-2"></i>Mes inscriptions
                            </a></li>
                            @if(auth()->user()->hasAnyRole(['super-admin','admin','formateur']))
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-grid me-2"></i>Administration
                            </a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-nav-outline">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-nav">S'inscrire</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
    <div style="background:rgba(16,185,129,.1);border-bottom:1px solid rgba(16,185,129,.2);padding:.75rem 0;">
        <div class="container d-flex align-items-center gap-2" style="color:#6ee7b7;font-size:.875rem;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div style="background:rgba(239,68,68,.1);border-bottom:1px solid rgba(239,68,68,.2);padding:.75rem 0;">
        <div class="container d-flex align-items-center gap-2" style="color:#fca5a5;font-size:.875rem;">
            <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
        </div>
    </div>
    @endif

    @yield('content')
</main>

<footer>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-icon" style="width:32px;height:32px;background:linear-gradient(135deg,var(--blue),var(--maroon));border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-mortarboard-fill text-white" style="font-size:.9rem;"></i>
                    </span>
                    <span class="brand-name">FormaPro</span>
                </div>
                <p>Votre partenaire de formation professionnelle. Des expertises certifiées, des sessions flexibles.</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Navigation</h6>
                <a href="{{ route('public.formations.index', app()->getLocale()) }}">Formations</a>
                <a href="{{ route('public.posts.index', app()->getLocale()) }}">Blog</a>
                <a href="{{ route('public.contact', app()->getLocale()) }}">Contact</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Compte</h6>
                <a href="{{ route('login') }}">Connexion</a>
                <a href="{{ route('register') }}">Inscription</a>
            </div>
            <div class="col-lg-4">
                <h6>Contact</h6>
                <p><i class="bi bi-envelope me-2" style="color:#7aaeff;"></i>contact@formapro.ma</p>
                <p><i class="bi bi-telephone me-2" style="color:#7aaeff;"></i>+212 5XX-XXXXXX</p>
                <p><i class="bi bi-geo-alt me-2" style="color:#7aaeff;"></i>Casablanca, Maroc</p>
            </div>
        </div>
        <div class="footer-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span>© {{ date('Y') }} FormaPro. Tous droits réservés.</span>
            <span>Built with <i class="bi bi-heart-fill" style="color:var(--maroon);"></i> in Casablanca</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>