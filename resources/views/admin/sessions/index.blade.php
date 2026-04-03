@extends('admin.layouts.app')
@section('title', 'Sessions')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center rounded mb-3">
    <h4 class="mb-0 fw-bold"><i class="bi bi-calendar3 me-2 text-danger"></i>Sessions</h4>
    <a href="{{ route('admin.sessions.create') }}" class="btn btn-crimson"><i class="bi bi-plus-lg me-1"></i>Nouvelle session</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Formation</th><th>Formateur</th><th>Début</th><th>Fin</th><th>Mode</th><th>Places</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($sessions as $s)
                <tr>
                    <td><strong>{{ $s->formation->title_fr }}</strong></td>
                    <td>{{ $s->trainer->name }}</td>
                    <td>{{ $s->start_date->format('d/m/Y H:i') }}</td>
                    <td>{{ $s->end_date->format('d/m/Y H:i') }}</td>
                    <td><span class="badge bg-info text-dark">{{ $s->mode->label() }}</span></td>
                    <td>{{ $s->getAvailableSeats() }} / {{ $s->capacity }}</td>
                    <td>{!! status_badge($s->status->value, 'session') !!}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.sessions.edit', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-sm btn-outline-danger" data-delete="{{ route('admin.sessions.destroy', $s) }}"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Aucune session.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sessions->hasPages())<div class="card-footer">{{ $sessions->links() }}</div>@endif
</div>
@endsection
