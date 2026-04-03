@extends('public.layouts.app')
@section('title', $formation->getSeoTitle(app()->getLocale()))
@section('meta_description', $formation->getMetaDescription(app()->getLocale()))
@section('canonical', $formation->getCanonicalUrl(app()->getLocale()))
@section('content')
<div class="bg-dark text-white py-5">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('public.home', app()->getLocale()) }}" class="text-muted">Accueil</a></li><li class="breadcrumb-item"><a href="{{ route('public.formations.index', app()->getLocale()) }}" class="text-muted">Formations</a></li><li class="breadcrumb-item active text-white">{{ $formation->getTitle() }}</li></ol></nav>
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-danger mb-2">{{ $formation->category->getName() }}</span>
                <h1 class="fw-bold">{{ $formation->getTitle() }}</h1>
                <p class="lead opacity-75">{{ $formation->getShortDescription() }}</p>
                <div class="d-flex gap-4 mt-3">
                    <div><i class="bi bi-clock me-1"></i> {{ format_duration($formation->duration) }}</div>
                    <div><i class="bi bi-bar-chart me-1"></i> {{ $formation->level->label(app()->getLocale()) }}</div>
                    <div><i class="bi bi-cash me-1"></i> <strong>{{ format_price($formation->price) }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <h3 class="fw-bold mb-3">{{ app()->getLocale() === 'fr' ? 'À propos de cette formation' : 'About this training' }}</h3>
            <div class="text-muted">{!! nl2br(e($formation->getDescription())) !!}</div>

            @if($formation->sessions->count())
            <h3 class="fw-bold mt-5 mb-3">{{ __('formations.sessions') }}</h3>
            <div class="row g-3">
                @foreach($formation->sessions->where('status', 'scheduled') as $session)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge" style="background:var(--crimson)">{{ $session->mode->label(app()->getLocale()) }}</span>
                                <small class="text-muted">{{ $session->getAvailableSeats() }} places</small>
                            </div>
                            <p class="mb-1 small"><i class="bi bi-calendar me-1 text-danger"></i><strong>{{ $session->start_date->format('d/m/Y') }}</strong> → {{ $session->end_date->format('d/m/Y') }}</p>
                            <p class="mb-1 small"><i class="bi bi-person me-1 text-danger"></i>{{ $session->trainer->name }}</p>
                            @if($session->city)<p class="mb-2 small"><i class="bi bi-geo-alt me-1 text-danger"></i>{{ $session->city }}</p>@endif
                            @auth
                            @if($session->hasAvailableSeats())
                            <form action="{{ route('public.enroll', app()->getLocale()) }}" method="POST">
                                @csrf <input type="hidden" name="session_id" value="{{ $session->id }}">
                                <button type="submit" class="btn btn-primary btn-sm w-100">{{ __('formations.enroll') }}</button>
                            </form>
                            @else
                            <button class="btn btn-secondary btn-sm w-100" disabled>Complet</button>
                            @endif
                            @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">Connectez-vous pour s'inscrire</a>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow position-sticky" style="top:80px">
                <div class="card-body p-4">
                    @if($formation->image)<img src="{{ Storage::url($formation->image) }}" class="img-fluid rounded mb-3" alt="{{ $formation->getTitle() }}">@endif
                    <h3 class="text-danger fw-bold mb-3">{{ format_price($formation->price) }}</h3>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-2"><i class="bi bi-clock text-danger me-2"></i>{{ format_duration($formation->duration) }}</li>
                        <li class="mb-2"><i class="bi bi-bar-chart text-danger me-2"></i>{{ $formation->level->label(app()->getLocale()) }}</li>
                        <li class="mb-2"><i class="bi bi-calendar3 text-danger me-2"></i>{{ $formation->sessions->count() }} {{ app()->getLocale() === 'fr' ? 'sessions' : 'sessions' }}</li>
                    </ul>
                    @auth
                    <a href="#sessions" class="btn btn-primary w-100">{{ __('formations.enroll') }}</a>
                    @else
                    <a href="{{ route('register') }}" class="btn btn-primary w-100 mb-2">S'inscrire gratuitement</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100">Déjà inscrit ? Connexion</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @if($related->count())
    <h3 class="fw-bold mt-5 mb-4">{{ app()->getLocale() === 'fr' ? 'Formations similaires' : 'Related Trainings' }}</h3>
    <div class="row g-4">
        @foreach($related as $r)
        <div class="col-md-4">
            <div class="card formation-card h-100">
                <div class="card-body"><h6>{{ $r->getTitle() }}</h6><p class="text-muted small">{{ format_price($r->price) }}</p></div>
                <div class="card-footer bg-transparent"><a href="{{ route('public.formations.show', ['locale' => app()->getLocale(), 'slug' => $r->getSlug()]) }}" class="btn btn-sm btn-outline-primary w-100">Voir</a></div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
