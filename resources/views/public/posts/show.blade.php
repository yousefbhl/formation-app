@extends('public.layouts.app')
@section('title', $post->getSeoTitle(app()->getLocale()))
@section('meta_description', $post->getMetaDescription(app()->getLocale()))
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('public.home', app()->getLocale()) }}">Accueil</a></li><li class="breadcrumb-item"><a href="{{ route('public.posts.index', app()->getLocale()) }}">Blog</a></li><li class="breadcrumb-item active">{{ Str::limit($post->getTitle(), 40) }}</li></ol></nav>
            <small class="text-danger fw-semibold">{{ $post->category->getName() }}</small>
            <h1 class="fw-bold mt-1 mb-2">{{ $post->getTitle() }}</h1>
            <p class="text-muted small mb-4"><i class="bi bi-person me-1"></i>{{ $post->author->name }} · <i class="bi bi-calendar me-1"></i>{{ $post->published_at?->format('d/m/Y') }}</p>
            @if($post->image)<img src="{{ Storage::url($post->image) }}" class="img-fluid rounded mb-4 w-100" style="max-height:400px;object-fit:cover">@endif
            <div class="post-content">{!! nl2br(e($post->getContent())) !!}</div>
            <hr class="mt-5"><a href="{{ route('public.posts.index', app()->getLocale()) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour au blog</a>
        </div>
    </div>
</div>
@endsection
