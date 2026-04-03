@extends('admin.layouts.app')
@section('title', 'Modifier utilisateur')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Modifier : {{ $user->name }}</h4></div>
<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Nom *</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Téléphone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
            <div class="row g-3 mb-3">
                <div class="col"><label class="form-label fw-semibold">Langue</label><select name="locale" class="form-select"><option value="fr" {{ old('locale', $user->locale) === 'fr' ? 'selected' : '' }}>Français</option><option value="en" {{ old('locale', $user->locale) === 'en' ? 'selected' : '' }}>English</option></select></div>
                <div class="col"><label class="form-label fw-semibold">Rôle *</label><select name="role" class="form-select" required><option value="">Choisir...</option>@foreach($roles as $r)<option value="{{ $r->name }}" {{ $user->hasRole($r->name) ? 'selected' : '' }}>{{ $r->name }}</option>@endforeach</select></div>
            </div>
            <button type="submit" class="btn btn-crimson"><i class="bi bi-save me-1"></i>Mettre à jour</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ms-2">Annuler</a>
        </form>
    </div>
</div>
@endsection
