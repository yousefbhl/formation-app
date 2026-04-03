@extends('admin.layouts.app')
@section('title', 'Nouvelle inscription')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Nouvelle inscription manuelle</h4></div>
<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('admin.enrollments.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Participant *</label><select name="user_id" class="form-select" required><option value="">Choisir...</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label fw-semibold">Session *</label><select name="formation_session_id" class="form-select" required><option value="">Choisir...</option>@foreach($sessions as $s)<option value="{{ $s->id }}" {{ old('formation_session_id') == $s->id ? 'selected' : '' }}>{{ $s->formation->title_fr }} — {{ $s->start_date->format('d/m/Y') }}</option>@endforeach</select></div>
            <button type="submit" class="btn btn-crimson"><i class="bi bi-save me-1"></i>Enregistrer</button>
            <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary ms-2">Annuler</a>
        </form>
    </div>
</div>
@endsection
