@extends('admin.layouts.app')
@section('title', 'Nouvelle catégorie')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Nouvelle catégorie</h4></div>
<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Nom FR *</label><input type="text" name="name_fr" class="form-control @error('name_fr') is-invalid @enderror" value="{{ old('name_fr') }}" required><div class="invalid-feedback">@error('name_fr'){{ $message }}@enderror</div></div>
            <div class="mb-3"><label class="form-label fw-semibold">Nom EN *</label><input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}" required></div>
            <button type="submit" class="btn btn-crimson"><i class="bi bi-save me-1"></i>Enregistrer</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary ms-2">Annuler</a>
        </form>
    </div>
</div>
@endsection
