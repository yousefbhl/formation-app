@extends('admin.layouts.app')
@section('title', 'Modifier session')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Modifier session</h4></div>
<div class="card" style="max-width:700px">
    <div class="card-body">
        <form action="{{ route('admin.sessions.update', $session) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Formation *</label><select name="formation_id" class="form-select" required>@foreach($formations as $f)<option value="{{ $f->id }}" {{ old('formation_id', $session->formation_id) == $f->id ? 'selected' : '' }}>{{ $f->title_fr }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Formateur *</label><select name="trainer_id" class="form-select" required>@foreach($trainers as $t)<option value="{{ $t->id }}" {{ old('trainer_id', $session->trainer_id) == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Date début *</label><input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date', $session->start_date->format('Y-m-d\TH:i')) }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Date fin *</label><input type="datetime-local" name="end_date" class="form-control" value="{{ old('end_date', $session->end_date->format('Y-m-d\TH:i')) }}" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Capacité *</label><input type="number" name="capacity" class="form-control" value="{{ old('capacity', $session->capacity) }}" min="1" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Mode *</label><select name="mode" class="form-select" required>@foreach($modes as $m)<option value="{{ $m->value }}" {{ old('mode', $session->mode->value) === $m->value ? 'selected' : '' }}>{{ $m->label() }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Statut *</label><select name="status" class="form-select" required>@foreach($statuses as $s)<option value="{{ $s->value }}" {{ old('status', $session->status->value) === $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Ville</label><input type="text" name="city" class="form-control" value="{{ old('city', $session->city) }}"></div>
                <div class="col-md-6"><label class="form-label">Lien de réunion</label><input type="url" name="meeting_link" class="form-control" value="{{ old('meeting_link', $session->meeting_link) }}"></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-crimson"><i class="bi bi-save me-1"></i>Mettre à jour</button>
                <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary ms-2">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
