@extends('public.layouts.app')
@section('title', seo_title(__('formations.title')))
@section('content')
<div class="bg-light py-4 border-bottom">
    <div class="container">
        <h1 class="fw-bold mb-1">{{ __('formations.all') }}</h1>
        <form method="GET" class="row g-2 mt-1">
            <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
            <div class="col-md-5"><input type="text" name="search" class="form-control" placeholder="{{ app()->getLocale() === 'fr' ? 'Rechercher...' : 'Search...' }}" value="{{ request('search') }}"></div>
            <div class="col-md-3"><select name="category" class="form-select" onchange="this.form.submit()"><option value="">{{ app()->getLocale() === 'fr' ? 'Toutes les catégories' : 'All categories' }}</option>@foreach($categories as $cat)<option value="{{ $cat->getSlug() }}" {{ request('category') === $cat->getSlug() ? 'selected' : '' }}>{{ $cat->getName() }}</option>@endforeach</select></div>
            <div class="col-md-2"><select name="level" class="form-select" onchange="this.form.submit()"><option value="">{{ app()->getLocale() === 'fr' ? 'Tous niveaux' : 'All levels' }}</option>@foreach(\App\Enums\FormationLevel::cases() as $l)<option value="{{ $l->value }}" {{ request('level') === $l->value ? 'selected' : '' }}>{{ $l->label(app()->getLocale()) }}</option>@endforeach</select></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>{{ app()->getLocale() === 'fr' ? 'Filtrer' : 'Filter' }}</button></div>
        </form>
    </div>
</div>
<div class="container py-5">
    <div class="row g-4">
        @forelse($formations as $f)
        <div class="col-md-6 col-lg-4">
            <div class="card formation-card h-100">
                @if($f->image)<img src="{{ Storage::url($f->image) }}" class="card-img-top" alt="{{ $f->getTitle() }}">@else<div class="d-flex align-items-center justify-content-center bg-light" style="height:200px"><i class="bi bi-book fs-1 text-muted"></i></div>@endif
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-light text-dark mb-2 align-self-start">{{ $f->category->getName() }}</span>
                    <h5 class="card-title">{{ $f->getTitle() }}</h5>
                    <p class="card-text text-muted small flex-grow-1">{{ Str::limit($f->getShortDescription(), 90) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                        <span class="fw-bold text-danger">{{ format_price($f->price) }}</span>
                        <div class="text-muted small"><i class="bi bi-clock me-1"></i>{{ format_duration($f->duration) }}</div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('public.formations.show', ['locale' => app()->getLocale(), 'slug' => $f->getSlug()]) }}" class="btn btn-primary w-100">{{ __('formations.enroll') }}</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5"><i class="bi bi-search fs-1 text-muted d-block mb-3"></i><p class="text-muted">{{ app()->getLocale() === 'fr' ? 'Aucune formation trouvée.' : 'No trainings found.' }}</p></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $formations->withQueryString()->links() }}</div>
</div>
@endsection
