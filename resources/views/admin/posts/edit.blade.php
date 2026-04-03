@extends('admin.layouts.app')
@section('title', 'Modifier article')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Modifier : {{ Str::limit($post->title_fr, 40) }}</h4></div>
<form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card"><div class="card-body">
                <ul class="nav nav-tabs mb-3"><li class="nav-item"><button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#fr">🇫🇷 FR</button></li><li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#en">🇬🇧 EN</button></li></ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="fr">
                        <div class="mb-3"><label class="form-label fw-semibold">Titre FR *</label><input type="text" name="title_fr" class="form-control" value="{{ old('title_fr', $post->title_fr) }}" required></div>
                        <div class="mb-3"><label class="form-label fw-semibold">Contenu FR *</label><textarea name="content_fr" class="form-control" rows="10" required>{{ old('content_fr', $post->content_fr) }}</textarea></div>
                        <div class="mb-3"><label class="form-label">SEO Title FR</label><input type="text" name="seo_title_fr" class="form-control" value="{{ old('seo_title_fr', $post->seo_title_fr) }}"></div>
                        <div class="mb-3"><label class="form-label">Meta Description FR</label><textarea name="meta_description_fr" class="form-control" rows="2">{{ old('meta_description_fr', $post->meta_description_fr) }}</textarea></div>
                    </div>
                    <div class="tab-pane fade" id="en">
                        <div class="mb-3"><label class="form-label fw-semibold">Title EN *</label><input type="text" name="title_en" class="form-control" value="{{ old('title_en', $post->title_en) }}" required></div>
                        <div class="mb-3"><label class="form-label fw-semibold">Content EN *</label><textarea name="content_en" class="form-control" rows="10" required>{{ old('content_en', $post->content_en) }}</textarea></div>
                        <div class="mb-3"><label class="form-label">SEO Title EN</label><input type="text" name="seo_title_en" class="form-control" value="{{ old('seo_title_en', $post->seo_title_en) }}"></div>
                        <div class="mb-3"><label class="form-label">Meta Description EN</label><textarea name="meta_description_en" class="form-control" rows="2">{{ old('meta_description_en', $post->meta_description_en) }}</textarea></div>
                    </div>
                </div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4"><div class="card-body">
                <div class="mb-3"><label class="form-label fw-semibold">Catégorie *</label><select name="category_id" class="form-select" required>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name_fr }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label fw-semibold">Statut</label><select name="status" class="form-select"><option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Brouillon</option><option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Publié</option><option value="archived" {{ old('status', $post->status) === 'archived' ? 'selected' : '' }}>Archivé</option></select></div>
                <div class="mb-3"><label class="form-label">Image</label>@if($post->image)<img src="{{ Storage::url($post->image) }}" class="d-block mb-2 img-thumbnail" style="max-height:80px">@endif<input type="file" name="image" class="form-control" accept="image/*"></div>
            </div></div>
            <button type="submit" class="btn btn-crimson w-100"><i class="bi bi-save me-1"></i>Mettre à jour</button>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary w-100 mt-2">Annuler</a>
        </div>
    </div>
</form>
@endsection
