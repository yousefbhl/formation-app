@extends('admin.layouts.app')
@section('title', 'Inscriptions')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center rounded mb-3">
    <h4 class="mb-0 fw-bold"><i class="bi bi-person-check me-2 text-danger"></i>Inscriptions</h4>
    <a href="{{ route('admin.enrollments.create') }}" class="btn btn-crimson"><i class="bi bi-plus-lg me-1"></i>Nouvelle inscription</a>
</div>
<div class="card mb-3"><div class="card-body py-2"><form method="GET"><select name="status" class="form-select" style="max-width:200px" onchange="this.form.submit()"><option value="">Tous les statuts</option>@foreach($statuses as $s)<option value="{{ $s->value }}" {{ request('status') === $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>@endforeach</select></form></div></div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Référence</th><th>Participant</th><th>Formation</th><th>Session</th><th>Statut</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($enrollments as $e)
                <tr>
                    <td><code>{{ $e->reference }}</code></td>
                    <td><strong>{{ $e->user->name }}</strong><br><small class="text-muted">{{ $e->user->email }}</small></td>
                    <td>{{ $e->session->formation->title_fr }}</td>
                    <td><small>{{ $e->session->start_date->format('d/m/Y') }}</small></td>
                    <td>
                        <select class="form-select form-select-sm w-auto" onchange="updateStatus({{ $e->id }}, this.value)">
                            @foreach($statuses as $s)<option value="{{ $s->value }}" {{ $e->status === $s ? 'selected' : '' }}>{{ $s->label() }}</option>@endforeach
                        </select>
                    </td>
                    <td><small>{{ $e->created_at->format('d/m/Y') }}</small></td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-danger" data-delete="{{ route('admin.enrollments.destroy', $e) }}"><i class="bi bi-trash"></i></button></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucune inscription.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($enrollments->hasPages())<div class="card-footer">{{ $enrollments->withQueryString()->links() }}</div>@endif
</div>
@endsection
@push('scripts')
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
function updateStatus(id, status) {
    fetch(`/admin/enrollments/${id}/status`, {
        method:'PATCH', headers:{'X-CSRF-TOKEN':csrf,'Content-Type':'application/json','Accept':'application/json'},
        body: JSON.stringify({status})
    }).then(r=>r.json()).then(d=>{ if(d.success) location.reload(); });
}
</script>
@endpush
