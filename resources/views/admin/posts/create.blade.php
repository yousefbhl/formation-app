@extends('admin.layouts.app')
@section('title', 'Nouvel article')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Nouvel article</h4></div>
<form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3"><li class="nav-item"><button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#fr">🇫🇷 FR</button></li><li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#en">🇬🇧 EN</button></li></ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="fr">
                            <div class="mb-3"><label class="form-label fw-semibold">Titre FR *</label><input type="text" name="title_fr" class="form-control" value="{{ old('title_fr') }}" required></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Contenu FR *</label><textarea name="content_fr" class="form-control" rows="10" required>{{ old('content_fr') }}</textarea></div>
                            <div class="mb-3"><label class="form-label">SEO Title FR</label><input type="text" name="seo_title_fr" class="form-control" value="{{ old('seo_title_fr') }}"></div>
                            <div class="mb-3"><label class="form-label">Meta Description FR</label><textarea name="meta_description_fr" class="form-control" rows="2">{{ old('meta_description_fr') }}</textarea></div>
                        </div>
                        <div class="tab-pane fade" id="en">
                            <div class="mb-3"><label class="form-label fw-semibold">Title EN *</label><input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}" required></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Content EN *</label><textarea name="content_en" class="form-control" rows="10" required>{{ old('content_en') }}</textarea></div>
                            <div class="mb-3"><label class="form-label">SEO Title EN</label><input type="text" name="seo_title_en" class="form-control" value="{{ old('seo_title_en') }}"></div>
                            <div class="mb-3"><label class="form-label">Meta Description EN</label><textarea name="meta_description_en" class="form-control" rows="2">{{ old('meta_description_en') }}</textarea></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4"><div class="card-body">
                <div class="mb-3"><label class="form-label fw-semibold">Catégorie *</label><select name="category_id" class="form-select" required><option value="">Choisir...</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name_fr }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label fw-semibold">Statut</label><select name="status" class="form-select"><option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Brouillon</option><option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Publié</option><option value="archived">Archivé</option></select></div>
                <div class="mb-3"><label class="form-label fw-semibold">Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
            </div></div>
            <button type="submit" class="btn btn-crimson w-100"><i class="bi bi-save me-1"></i>Enregistrer</button>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary w-100 mt-2">Annuler</a>
        </div>
    </div>
</form>
@endsection
