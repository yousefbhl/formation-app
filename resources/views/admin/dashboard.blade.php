@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="page-header">
    <div>
        <h4>Tableau de bord</h4>
        <p style="font-size:.8rem;color:var(--muted);margin:.25rem 0 0;">{{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>
    <span style="font-size:.75rem;color:var(--muted);background:var(--card);border:1px solid var(--border);padding:.35rem .75rem;border-radius:50px;">
        <i class="bi bi-circle-fill me-1" style="color:#10b981;font-size:.5rem;"></i> Système opérationnel
    </span>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Formations</div>
                    <div class="stat-num">{{ $stats['formations'] }}</div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-book-half"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card maroon">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Sessions</div>
                    <div class="stat-num">{{ $stats['sessions'] }}</div>
                </div>
                <div class="stat-icon maroon"><i class="bi bi-calendar3"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card green">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Inscriptions</div>
                    <div class="stat-num">{{ $stats['enrollments'] }}</div>
                </div>
                <div class="stat-icon green"><i class="bi bi-person-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card purple">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Revenus</div>
                    <div class="stat-num" style="font-size:1.3rem;">{{ number_format($stats['revenue'], 0, ',', ' ') }}</div>
                    <div style="font-size:.7rem;color:var(--muted);">MAD</div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- RECENT ENROLLMENTS --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Dernières inscriptions</span>
                <a href="{{ route('admin.enrollments.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Participant</th>
                            <th>Formation</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEnrollments as $e)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:30px;height:30px;background:linear-gradient(135deg,var(--blue),var(--maroon));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:#fff;flex-shrink:0;">
                                        {{ strtoupper(substr($e->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:600;font-size:.825rem;">{{ $e->user->name }}</div>
                                        <div style="font-size:.75rem;color:var(--muted);">{{ $e->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:.825rem;">{{ Str::limit($e->session->formation->title_fr, 30) }}</td>
                            <td>{!! status_badge($e->status->value, 'enrollment') !!}</td>
                            <td style="font-size:.775rem;color:var(--muted);">{{ $e->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4" style="color:var(--muted);font-size:.875rem;">Aucune inscription récente.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SIDEBAR CARDS --}}
    <div class="col-lg-5">
        {{-- UPCOMING SESSIONS --}}
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Sessions à venir</span>
                <a href="{{ route('admin.sessions.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @forelse($upcomingSessions as $s)
                <div style="padding:.875rem 1.25rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;gap:1rem;">
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:.825rem;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $s->formation->title_fr }}
                        </div>
                        <div style="font-size:.75rem;color:var(--muted);margin-top:.15rem;">
                            <i class="bi bi-person me-1"></i>{{ $s->trainer->name }}
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <div style="font-size:.75rem;font-weight:600;color:#7aaeff;">{{ $s->start_date->format('d/m/Y') }}</div>
                        <div style="font-size:.7rem;color:var(--muted);">{{ $s->start_date->format('H:i') }}</div>
                    </div>
                </div>
                @empty
                <div style="padding:2rem;text-align:center;color:var(--muted);font-size:.875rem;">Aucune session prévue.</div>
                @endforelse
            </div>
        </div>

        {{-- UNREAD MESSAGES --}}
        @if($stats['contacts'] > 0)
        <div class="card" style="border-color:rgba(245,158,11,.2);background:rgba(245,158,11,.04);">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:40px;height:40px;background:rgba(245,158,11,.15);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-envelope-exclamation" style="color:#fcd34d;"></i>
                </div>
                <div>
                    <div style="font-weight:600;font-size:.875rem;color:var(--text);">{{ $stats['contacts'] }} message(s) non lu(s)</div>
                    <a href="{{ route('admin.contacts.index') }}" style="font-size:.8rem;color:#fcd34d;text-decoration:none;">Consulter →</a>
                </div>
            </div>
        </div>
        @endif

        {{-- QUICK ACTIONS --}}
        <div class="card mt-3">
            <div class="card-header">Actions rapides</div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('admin.formations.create') }}" class="btn btn-crimson">
                    <i class="bi bi-plus-lg me-2"></i>Nouvelle formation
                </a>
                <a href="{{ route('admin.sessions.create') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-calendar-plus me-2"></i>Nouvelle session
                </a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-person-plus me-2"></i>Nouvel utilisateur
                </a>
            </div>
        </div>
    </div>
</div>

@endsection