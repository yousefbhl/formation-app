@extends('admin.layouts.app')
@section('title', 'Modifier catégorie')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Modifier : {{ $category->name_fr }}</h4></div>
<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Nom FR *</label><input type="text" name="name_fr" class="form-control" value="{{ old('name_fr', $category->name_fr) }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Nom EN *</label><input type="text" name="name_en" class="form-control" value="{{ old('name_en', $category->name_en) }}" required></div>
            <button type="submit" class="btn btn-crimson"><i class="bi bi-save me-1"></i>Mettre à jour</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary ms-2">Annuler</a>
        </form>
    </div>
</div>
@endsection
