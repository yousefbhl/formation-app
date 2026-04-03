<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w:   260px;
            --navy:        #050d1f;
            --navy-2:      #080f20;
            --navy-3:      #0c1830;
            --blue:        #1a4fa8;
            --blue-light:  #2563eb;
            --blue-glow:   rgba(26,79,168,.2);
            --maroon:      #6b1530;
            --border:      rgba(255,255,255,.06);
            --text:        #e8edf8;
            --muted:       rgba(232,237,248,.45);
            --card:        rgba(255,255,255,.025);
            --radius:      12px;
            --transition:  .2s cubic-bezier(.4,0,.2,1);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            color: var(--text);
            margin: 0;
        }

        h1,h2,h3,h4,h5,h6 { font-family: 'Syne', sans-serif; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--navy-2);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform var(--transition);
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .sidebar-brand .logo {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--blue), var(--maroon));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .sidebar-brand h5 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            color: var(--text);
            margin: 0;
            font-size: 1rem;
            letter-spacing: -.01em;
        }

        .sidebar-brand small {
            display: block;
            font-size: .7rem;
            color: var(--muted);
            margin-top: .1rem;
        }

        .sidebar-nav { flex: 1; padding: 1rem 0; overflow-y: auto; }

        .nav-section {
            padding: .75rem 1.25rem .25rem;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(255,255,255,.2);
        }

        .nav-item-custom {
            margin: 2px .75rem;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem .75rem;
            border-radius: 8px;
            color: var(--muted);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            transition: all var(--transition);
            position: relative;
        }

        .nav-link-custom i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .nav-link-custom:hover {
            background: rgba(255,255,255,.04);
            color: var(--text);
        }

        .nav-link-custom.active {
            background: rgba(26,79,168,.15);
            color: #7aaeff;
            border: 1px solid rgba(26,79,168,.2);
        }

        .nav-link-custom.active i { color: #7aaeff; }

        .sidebar-footer {
            padding: 1rem .75rem;
            border-top: 1px solid var(--border);
        }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            background: rgba(5,13,31,.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .topbar-left { display: flex; align-items: center; gap: 1rem; }

        .page-title-bar {
            font-family: 'Syne', sans-serif;
            font-size: .9rem;
            font-weight: 700;
            color: var(--text);
        }

        .topbar-right { display: flex; align-items: center; gap: .75rem; }

        .topbar-btn {
            width: 36px;
            height: 36px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            text-decoration: none;
            font-size: .875rem;
            transition: all var(--transition);
            cursor: pointer;
        }

        .topbar-btn:hover { background: rgba(255,255,255,.06); color: var(--text); }

        .user-menu {
            display: flex;
            align-items: center;
            gap: .75rem;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: .35rem .75rem .35rem .35rem;
            cursor: pointer;
            transition: all var(--transition);
        }

        .user-menu:hover { border-color: rgba(255,255,255,.12); }

        .user-avatar {
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, var(--blue), var(--maroon));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .7rem;
            font-weight: 700;
            color: #fff;
        }

        .user-name { font-size: .8rem; font-weight: 500; color: var(--text); }

        /* ── MAIN CONTENT ── */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content-body { padding: 1.5rem; flex: 1; }

        /* ── PAGE HEADER ── */
        .page-header {
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .page-header h4 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text);
            margin: 0;
            letter-spacing: -.02em;
        }

        /* ── CARDS ── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            font-family: 'Syne', sans-serif;
            font-size: .875rem;
            font-weight: 700;
            color: var(--text);
            padding: 1rem 1.25rem;
        }

        .card-body { padding: 1.25rem; }
        .card-footer { background: transparent; border-top: 1px solid var(--border); }

        /* ── STAT CARDS ── */
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            transition: all var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
        }

        .stat-card.blue::before  { background: linear-gradient(90deg, var(--blue), var(--blue-light)); }
        .stat-card.maroon::before { background: linear-gradient(90deg, var(--maroon), #9b3060); }
        .stat-card.green::before  { background: linear-gradient(90deg, #059669, #10b981); }
        .stat-card.purple::before { background: linear-gradient(90deg, #7c3aed, #a78bfa); }

        .stat-card:hover { border-color: rgba(255,255,255,.1); transform: translateY(-2px); }

        .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--text);
        }

        .stat-label {
            font-size: .8rem;
            color: var(--muted);
            margin-top: .25rem;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .stat-icon.blue   { background: rgba(26,79,168,.2);  color: #7aaeff; }
        .stat-icon.maroon { background: rgba(107,21,48,.2);  color: #f9a8d4; }
        .stat-icon.green  { background: rgba(5,150,105,.2);  color: #6ee7b7; }
        .stat-icon.purple { background: rgba(124,58,237,.2); color: #c4b5fd; }

        /* ── BUTTONS ── */
        .btn-primary {
            background: var(--blue) !important;
            border-color: var(--blue) !important;
            border-radius: 8px;
            font-weight: 600;
            font-size: .875rem;
            transition: all var(--transition);
        }

        .btn-primary:hover { background: var(--blue-light) !important; border-color: var(--blue-light) !important; }

        .btn-crimson {
            background: linear-gradient(135deg, var(--blue), var(--blue-light));
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: .875rem;
            padding: .5rem 1rem;
            transition: all var(--transition);
        }

        .btn-crimson:hover { opacity: .9; transform: translateY(-1px); color: #fff; }

        .btn-outline-secondary {
            border-color: var(--border) !important;
            color: var(--muted) !important;
            border-radius: 8px;
            font-size: .875rem;
        }

        .btn-outline-secondary:hover { background: rgba(255,255,255,.05) !important; color: var(--text) !important; }

        .btn-outline-primary {
            border-color: rgba(26,79,168,.4) !important;
            color: #7aaeff !important;
            border-radius: 8px;
            font-size: .875rem;
        }

        .btn-outline-primary:hover { background: rgba(26,79,168,.15) !important; }

        .btn-outline-danger {
            border-color: rgba(239,68,68,.3) !important;
            color: #fca5a5 !important;
            border-radius: 8px;
            font-size: .875rem;
        }

        .btn-outline-danger:hover { background: rgba(239,68,68,.1) !important; }

        /* ── TABLE ── */
        .table {
            color: var(--text);
            margin: 0;
        }

        .table th {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            border-color: var(--border);
            padding: .75rem 1rem;
            background: rgba(255,255,255,.02);
        }

        .table td {
            border-color: var(--border);
            padding: .85rem 1rem;
            vertical-align: middle;
            font-size: .875rem;
        }

        .table-hover tbody tr:hover { background: rgba(255,255,255,.025); }

        /* ── BADGES ── */
        .badge {
            font-weight: 600;
            font-size: .7rem;
            border-radius: 50px;
            padding: .3rem .65rem;
        }

        .badge.bg-warning  { background: rgba(245,158,11,.15) !important; color: #fcd34d !important; }
        .badge.bg-success  { background: rgba(5,150,105,.15)  !important; color: #6ee7b7 !important; }
        .badge.bg-danger   { background: rgba(239,68,68,.15)  !important; color: #fca5a5 !important; }
        .badge.bg-primary  { background: rgba(26,79,168,.2)   !important; color: #7aaeff !important; }
        .badge.bg-info     { background: rgba(6,182,212,.15)  !important; color: #67e8f9 !important; }
        .badge.bg-secondary{ background: rgba(255,255,255,.08) !important; color: var(--muted) !important; }
        .badge.bg-light    { background: rgba(255,255,255,.06) !important; color: var(--text) !important; }

        /* ── FORM CONTROLS ── */
        .form-control, .form-select {
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            font-size: .875rem;
            transition: all var(--transition);
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,.06);
            border-color: rgba(26,79,168,.5);
            color: var(--text);
            box-shadow: 0 0 0 3px rgba(26,79,168,.12);
        }

        .form-control::placeholder { color: var(--muted); }
        .form-select option { background: var(--navy-2); }
        .form-label { font-size: .825rem; color: var(--muted); margin-bottom: .4rem; }

        .input-group-text {
            background: rgba(255,255,255,.04);
            border-color: var(--border);
            color: var(--muted);
        }

        /* ── ALERTS ── */
        .alert {
            border-radius: var(--radius);
            border: none;
            font-size: .875rem;
            padding: .85rem 1rem;
        }

        .alert-success { background: rgba(5,150,105,.1); color: #6ee7b7; border: 1px solid rgba(5,150,105,.2); }
        .alert-danger  { background: rgba(239,68,68,.1); color: #fca5a5; border: 1px solid rgba(239,68,68,.2); }

        /* ── PAGINATION ── */
        .pagination .page-link {
            background: var(--card);
            border-color: var(--border);
            color: var(--muted);
            border-radius: 8px !important;
            margin: 0 2px;
            font-size: .825rem;
        }

        .pagination .page-link:hover { background: rgba(26,79,168,.15); color: #7aaeff; border-color: rgba(26,79,168,.3); }
        .pagination .active .page-link { background: var(--blue); border-color: var(--blue); color: #fff; }

        /* ── DROPDOWN ── */
        .dropdown-menu {
            background: var(--navy-3);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: .5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        }

        .dropdown-item {
            color: var(--muted);
            border-radius: 6px;
            font-size: .825rem;
            padding: .5rem .75rem;
        }

        .dropdown-item:hover { background: rgba(255,255,255,.05); color: var(--text); }
        .dropdown-divider { border-color: var(--border); }

        /* ── NAV TABS ── */
        .nav-tabs { border-bottom: 1px solid var(--border); }
        .nav-tabs .nav-link { color: var(--muted); border: none; padding: .6rem 1rem; font-size: .875rem; border-bottom: 2px solid transparent; }
        .nav-tabs .nav-link.active { color: #7aaeff; border-bottom-color: #7aaeff; background: none; }
        .nav-tabs .nav-link:hover { color: var(--text); }

        /* ── LIST GROUP ── */
        .list-group-item {
            background: transparent;
            border-color: var(--border);
            color: var(--text);
            font-size: .875rem;
        }

        /* ── CODE ── */
        code {
            background: rgba(26,79,168,.15);
            color: #7aaeff;
            padding: .15rem .4rem;
            border-radius: 4px;
            font-size: .8rem;
        }

        /* ── MOBILE ── */
        @media(max-width:768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.2); }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo"><i class="bi bi-mortarboard-fill text-white"></i></div>
        <div>
            <h5>FormaPro</h5>
            <small>{{ auth()->user()->name }}</small>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section">Principal</div>
        <div class="nav-item-custom">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Tableau de bord
            </a>
        </div>

        @can('manage-formations')
        <div class="nav-section">Formations</div>
        <div class="nav-item-custom">
            <a href="{{ route('admin.formations.index') }}" class="nav-link-custom {{ request()->routeIs('admin.formations.*') ? 'active' : '' }}">
                <i class="bi bi-book-half"></i> Formations
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('admin.categories.index') }}" class="nav-link-custom {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i> Catégories
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('admin.sessions.index') }}" class="nav-link-custom {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Sessions
            </a>
        </div>
        <div class="nav-item-custom">
            <a href="{{ route('admin.enrollments.index') }}" class="nav-link-custom {{ request()->routeIs('admin.enrollments.*') ? 'active' : '' }}">
                <i class="bi bi-person-check"></i> Inscriptions
            </a>
        </div>
        @endcan

        @can('manage-blog')
        <div class="nav-section">Contenu</div>
        <div class="nav-item-custom">
            <a href="{{ route('admin.posts.index') }}" class="nav-link-custom {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                <i class="bi bi-newspaper"></i> Articles
            </a>
        </div>
        @endcan

        @can('manage-users')
        <div class="nav-section">Administration</div>
        <div class="nav-item-custom">
            <a href="{{ route('admin.users.index') }}" class="nav-link-custom {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Utilisateurs
            </a>
        </div>
        @endcan

        <div class="nav-item-custom">
            <a href="{{ route('admin.contacts.index') }}" class="nav-link-custom {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Messages
            </a>
        </div>

        <div class="nav-section">Site</div>
        <div class="nav-item-custom">
            <a href="{{ url('/fr') }}" class="nav-link-custom" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> Voir le site
            </a>
        </div>
    </div>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="nav-link-custom border-0 bg-transparent w-100 text-start" style="color:rgba(252,165,165,.6);">
                <i class="bi bi-box-arrow-right" style="color:rgba(252,165,165,.6);"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <button class="topbar-btn border-0 d-md-none" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="bi bi-list"></i>
            </button>
            <span class="page-title-bar d-none d-md-block">@yield('title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <a href="{{ url('/fr') }}" class="topbar-btn" target="_blank" title="Voir le site">
                <i class="bi bi-globe"></i>
            </a>
            <a href="{{ url('/fr') }}" class="topbar-btn" title="FR">
                <span style="font-size:.7rem;font-weight:700;">FR</span>
            </a>
            <a href="{{ url('/en') }}" class="topbar-btn" title="EN">
                <span style="font-size:.7rem;font-weight:700;">EN</span>
            </a>
            <div class="dropdown">
                <div class="user-menu dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <span class="user-name d-none d-md-block">{{ auth()->user()->name }}</span>
                </div>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item" style="font-size:.75rem;color:var(--muted);">{{ auth()->user()->email }}</span></li>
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
        </div>
    </div>

    <div class="content-body">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible mb-3" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" style="filter:invert(1);opacity:.5;"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 alert-dismissible mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" style="filter:invert(1);opacity:.5;"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    // AJAX delete
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('[data-delete]');
        if (!btn) return;
        e.preventDefault();
        if (!confirm('Supprimer cet élément ?')) return;
        fetch(btn.dataset.delete, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        }).then(r => r.json()).then(d => {
            if (d.success) btn.closest('tr')?.remove() || location.reload();
        });
    });

    // Toggle status
    document.addEventListener('change', function(e) {
        const sel = e.target.closest('[data-status-url]');
        if (!sel) return;
        fetch(sel.dataset.statusUrl, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ status: sel.value })
        }).then(r => r.json());
    });

    // Instant search
    let searchTimer;
    document.addEventListener('input', function(e) {
        if (!e.target.matches('[data-instant-search]')) return;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => e.target.closest('form')?.submit(), 400);
    });
</script>
@stack('scripts')
</body>
</html>