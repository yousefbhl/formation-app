@extends('public.layouts.app')
@section('title', seo_title())
@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="container" style="position:relative;z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge fade-up">
                    <i class="bi bi-stars"></i>
                    {{ app()->getLocale() === 'fr' ? 'Plateforme de formation professionnelle' : 'Professional Training Platform' }}
                </div>
                <h1 class="fade-up fade-up-1">
                    {{ app()->getLocale() === 'fr' ? 'Développez vos' : 'Develop Your' }}<br>
                    <span class="accent">{{ app()->getLocale() === 'fr' ? 'compétences' : 'Skills' }}</span><br>
                    {{ app()->getLocale() === 'fr' ? 'dès aujourd\'hui' : 'Today' }}
                </h1>
                <p class="fade-up fade-up-2">
                    {{ app()->getLocale() === 'fr'
                        ? 'Des formations professionnelles adaptées à vos besoins, dispensées par des experts certifiés.'
                        : 'Professional training tailored to your needs, delivered by certified experts.' }}
                </p>
                <div class="hero-cta fade-up fade-up-3">
                    <a href="{{ route('public.formations.index', app()->getLocale()) }}" class="btn-primary-custom">
                        {{ app()->getLocale() === 'fr' ? 'Explorer les formations' : 'Browse Trainings' }}
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('public.contact', app()->getLocale()) }}" class="btn-ghost">
                        {{ app()->getLocale() === 'fr' ? 'Nous contacter' : 'Contact Us' }}
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                {{-- Decorative visual --}}
                <div style="position:relative;height:380px;">
                    <div style="position:absolute;top:0;right:0;width:260px;height:260px;background:linear-gradient(135deg,rgba(26,79,168,.3),rgba(107,21,48,.2));border-radius:24px;border:1px solid rgba(255,255,255,.07);backdrop-filter:blur(20px);padding:2rem;">
                        <div style="font-family:'Syne',sans-serif;font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:1.5rem;">Formations actives</div>
                        @foreach($formations->take(3) as $f)
                        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
                            <div style="width:36px;height:36px;background:rgba(26,79,168,.3);border-radius:8px;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-book" style="color:#7aaeff;font-size:.85rem;"></i>
                            </div>
                            <div>
                                <div style="font-size:.8rem;font-weight:600;color:var(--white);line-height:1.2;">{{ Str::limit($f->getTitle(), 28) }}</div>
                                <div style="font-size:.7rem;color:rgba(255,255,255,.4);">{{ format_price($f->price) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div style="position:absolute;bottom:0;left:0;width:200px;height:140px;background:linear-gradient(135deg,rgba(107,21,48,.3),rgba(26,79,168,.2));border-radius:16px;border:1px solid rgba(255,255,255,.07);padding:1.5rem;">
                        <div style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;background:linear-gradient(135deg,#7aaeff,#a78bfa);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">{{ $formations->count() }}+</div>
                        <div style="font-size:.8rem;color:rgba(255,255,255,.5);">{{ app()->getLocale() === 'fr' ? 'Formations disponibles' : 'Available trainings' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="stats-bar">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-4 col-md-3 stat-item">
                <div class="num">{{ $formations->count() }}+</div>
                <div class="label">{{ app()->getLocale() === 'fr' ? 'Formations' : 'Trainings' }}</div>
            </div>
            <div class="col-4 col-md-3 stat-item">
                <div class="num">{{ $categories->count() }}</div>
                <div class="label">{{ app()->getLocale() === 'fr' ? 'Catégories' : 'Categories' }}</div>
            </div>
            <div class="col-4 col-md-3 stat-item">
                <div class="num">100%</div>
                <div class="label">{{ app()->getLocale() === 'fr' ? 'En ligne' : 'Online' }}</div>
            </div>
        </div>
    </div>
</div>

{{-- FORMATIONS --}}
<section style="padding:5rem 0;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <div class="section-label">{{ app()->getLocale() === 'fr' ? 'Catalogue' : 'Catalog' }}</div>
                <h2 class="section-title">{{ app()->getLocale() === 'fr' ? 'Formations populaires' : 'Popular Trainings' }}</h2>
            </div>
            <a href="{{ route('public.formations.index', app()->getLocale()) }}" class="btn-ghost" style="white-space:nowrap;">
                {{ app()->getLocale() === 'fr' ? 'Voir tout' : 'View all' }} <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($formations as $f)
            <div class="col-md-6 col-lg-4">
                <div class="formation-card">
                    @if($f->image)
                        <img src="{{ Storage::url($f->image) }}" class="card-img" alt="{{ $f->getTitle() }}">
                    @else
                        <div class="card-img-placeholder">
                            <i class="bi bi-book"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <span class="category-tag">{{ $f->category->getName() }}</span>
                        <div class="card-title-custom">{{ $f->getTitle() }}</div>
                        <div class="card-desc">{{ Str::limit($f->getShortDescription(), 90) }}</div>
                        <div class="card-meta">
                            <span class="card-price">{{ format_price($f->price) }}</span>
                            <span class="card-duration"><i class="bi bi-clock me-1"></i>{{ format_duration($f->duration) }}</span>
                        </div>
                    </div>
                    <div class="card-footer-custom">
                        <a href="{{ route('public.formations.show', ['locale' => app()->getLocale(), 'slug' => $f->getSlug()]) }}" class="btn-card">
                            {{ app()->getLocale() === 'fr' ? 'Voir la formation' : 'View Training' }}
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<hr class="section-divider">

{{-- CATEGORIES --}}
<section style="padding:5rem 0;">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">{{ app()->getLocale() === 'fr' ? 'Explorer par domaine' : 'Explore by Domain' }}</div>
            <h2 class="section-title">{{ app()->getLocale() === 'fr' ? 'Nos catégories' : 'Our Categories' }}</h2>
        </div>
        <div class="row g-3">
            @foreach($categories as $cat)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('public.formations.index', ['locale' => app()->getLocale(), 'category' => $cat->getSlug()]) }}" class="category-chip">
                    <div class="chip-icon">
                        <i class="bi bi-bookmark-check" style="color:#7aaeff;"></i>
                    </div>
                    <h6>{{ $cat->getName() }}</h6>
                    <small>{{ $cat->formations_count }} {{ app()->getLocale() === 'fr' ? 'formations' : 'trainings' }}</small>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- BLOG --}}
@if($posts->count())
<hr class="section-divider">
<section style="padding:5rem 0;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <div class="section-label">Blog</div>
                <h2 class="section-title">{{ app()->getLocale() === 'fr' ? 'Derniers articles' : 'Latest Articles' }}</h2>
            </div>
            <a href="{{ route('public.posts.index', app()->getLocale()) }}" class="btn-ghost">
                {{ app()->getLocale() === 'fr' ? 'Voir tout' : 'View all' }} <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($posts as $post)
            <div class="col-md-4">
                <div class="blog-card">
                    <div class="blog-tag">{{ $post->category->getName() }}</div>
                    <h5 style="font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:var(--white);margin-bottom:.5rem;line-height:1.3;">
                        {{ $post->getTitle() }}
                    </h5>
                    <p style="font-size:.8rem;color:var(--muted);margin-bottom:1.5rem;">
                        {{ $post->author->name }} · {{ $post->published_at?->diffForHumans() }}
                    </p>
                    <a href="{{ route('public.posts.show', ['locale' => app()->getLocale(), 'slug' => $post->getSlug()]) }}"
                       style="font-size:.8rem;font-weight:600;color:#7aaeff;text-decoration:none;">
                        {{ app()->getLocale() === 'fr' ? 'Lire l\'article' : 'Read article' }} →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA BANNER --}}
<section style="padding:4rem 0;">
    <div class="container">
        <div style="background:linear-gradient(135deg,rgba(26,79,168,.2),rgba(107,21,48,.15));border:1px solid var(--border);border-radius:20px;padding:3rem;text-align:center;position:relative;overflow:hidden;">
            <div style="position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(26,79,168,.1),transparent 70%);"></div>
            <div style="position:relative;">
                <h2 class="section-title mb-3">{{ app()->getLocale() === 'fr' ? 'Prêt à vous lancer ?' : 'Ready to get started?' }}</h2>
                <p style="color:var(--muted);max-width:500px;margin:0 auto 2rem;">
                    {{ app()->getLocale() === 'fr' ? 'Rejoignez des milliers de professionnels qui ont fait confiance à FormaPro.' : 'Join thousands of professionals who trust FormaPro.' }}
                </p>
                <a href="{{ route('register') }}" class="btn-primary-custom" style="display:inline-flex;">
                    {{ app()->getLocale() === 'fr' ? 'Créer un compte gratuit' : 'Create a free account' }}
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection