@extends('admin.layouts.app')
@section('title', 'Modifier formation')
@section('content')
<div class="page-header rounded mb-3">
    <h4 class="mb-0 fw-bold"><i class="bi bi-pencil me-2 text-danger"></i>Modifier : {{ $formation->title_fr }}</h4>
</div>

<form action="{{ route('admin.formations.update', $formation) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">Contenu FR / EN</div>
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item"><button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#fr-tab">🇫🇷 Français</button></li>
                        <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#en-tab">🇬🇧 English</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="fr-tab">
                            <div class="mb-3"><label class="form-label fw-semibold">Titre FR *</label><input type="text" name="title_fr" class="form-control" value="{{ old('title_fr', $formation->title_fr) }}" required></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Description courte FR</label><textarea name="short_description_fr" class="form-control" rows="2">{{ old('short_description_fr', $formation->short_description_fr) }}</textarea></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Description complète FR</label><textarea name="description_fr" class="form-control" rows="5">{{ old('description_fr', $formation->description_fr) }}</textarea></div>
                        </div>
                        <div class="tab-pane fade" id="en-tab">
                            <div class="mb-3"><label class="form-label fw-semibold">Title EN *</label><input type="text" name="title_en" class="form-control" value="{{ old('title_en', $formation->title_en) }}" required></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Short description EN</label><textarea name="short_description_en" class="form-control" rows="2">{{ old('short_description_en', $formation->short_description_en) }}</textarea></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Full description EN</label><textarea name="description_en" class="form-control" rows="5">{{ old('description_en', $formation->description_en) }}</textarea></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">SEO</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">SEO Title FR</label><input type="text" name="seo_title_fr" class="form-control" value="{{ old('seo_title_fr', $formation->seo_title_fr) }}"></div>
                        <div class="col-md-6"><label class="form-label">SEO Title EN</label><input type="text" name="seo_title_en" class="form-control" value="{{ old('seo_title_en', $formation->seo_title_en) }}"></div>
                        <div class="col-md-6"><label class="form-label">Meta Description FR</label><textarea name="meta_description_fr" class="form-control" rows="2">{{ old('meta_description_fr', $formation->meta_description_fr) }}</textarea></div>
                        <div class="col-md-6"><label class="form-label">Meta Description EN</label><textarea name="meta_description_en" class="form-control" rows="2">{{ old('meta_description_en', $formation->meta_description_en) }}</textarea></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Paramètres</div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label fw-semibold">Catégorie *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $formation->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name_fr }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Statut *</label>
                        <select name="status" class="form-select" required>
                            @foreach($statuses as $s)
                            <option value="{{ $s->value }}" {{ old('status', $formation->status->value) === $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Niveau *</label>
                        <select name="level" class="form-select" required>
                            @foreach($levels as $l)
                            <option value="{{ $l->value }}" {{ old('level', $formation->level->value) === $l->value ? 'selected' : '' }}>{{ $l->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Prix (MAD) *</label><input type="number" name="price" class="form-control" value="{{ old('price', $formation->price) }}" min="0" step="0.01" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Durée (heures) *</label><input type="number" name="duration" class="form-control" value="{{ old('duration', $formation->duration) }}" min="1" required></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Image</label>
                        @if($formation->image)
                        <img src="{{ Storage::url($formation->image) }}" class="d-block mb-2 img-thumbnail" style="max-height:100px">
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-crimson w-100"><i class="bi bi-save me-2"></i>Mettre à jour</button>
            <a href="{{ route('admin.formations.index') }}" class="btn btn-outline-secondary w-100 mt-2">Annuler</a>
        </div>
    </div>
</form>
@endsection
