@extends('public.layouts.app')
@section('title', seo_title('Blog'))
@section('content')
<div class="bg-light py-4 border-bottom"><div class="container"><h1 class="fw-bold mb-0">Blog</h1></div></div>
<div class="container py-5">
    <div class="row g-4">
        @forelse($posts as $p)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                @if($p->image)<img src="{{ Storage::url($p->image) }}" class="card-img-top" style="height:200px;object-fit:cover" alt="{{ $p->getTitle() }}">@endif
                <div class="card-body d-flex flex-column">
                    <small class="text-danger fw-semibold mb-1">{{ $p->category->getName() }}</small>
                    <h5 class="card-title">{{ $p->getTitle() }}</h5>
                    <p class="text-muted small flex-grow-1">{{ $p->author->name }} · {{ $p->published_at?->format('d/m/Y') }}</p>
                    <a href="{{ route('public.posts.show', ['locale' => app()->getLocale(), 'slug' => $p->getSlug()]) }}" class="btn btn-outline-primary btn-sm align-self-start mt-2">Lire l'article</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">Aucun article disponible.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection
