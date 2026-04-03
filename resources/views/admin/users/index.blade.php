@extends('admin.layouts.app')
@section('title', 'Utilisateurs')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center rounded mb-3">
    <h4 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-danger"></i>Utilisateurs</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-crimson"><i class="bi bi-plus-lg me-1"></i>Nouvel utilisateur</a>
</div>
<div class="card mb-3"><div class="card-body py-2">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" style="max-width:300px" placeholder="Nom, email..." value="{{ request('search') }}" data-instant-search>
        <select name="role" class="form-select" style="max-width:200px" onchange="this.form.submit()">
            <option value="">Tous les rôles</option>
            @foreach($roles as $r)<option value="{{ $r->name }}" {{ request('role') === $r->name ? 'selected' : '' }}>{{ $r->name }}</option>@endforeach
        </select>
    </form>
</div></div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Langue</th><th>Statut</th><th>Créé</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>@foreach($u->roles as $r)<span class="badge bg-primary me-1">{{ $r->name }}</span>@endforeach</td>
                    <td><span class="badge bg-light text-dark">{{ strtoupper($u->locale) }}</span></td>
                    <td>
                        <button onclick="toggleUser({{ $u->id }}, this)" data-url="{{ route('admin.users.toggle', $u) }}"
                            class="btn btn-sm {{ $u->is_active ? 'btn-success' : 'btn-danger' }}">
                            {{ $u->is_active ? 'Actif' : 'Inactif' }}
                        </button>
                    </td>
                    <td><small>{{ $u->created_at->format('d/m/Y') }}</small></td>
                    <td class="text-end">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-sm btn-outline-danger" data-delete="{{ route('admin.users.destroy', $u) }}"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="card-footer">{{ $users->withQueryString()->links() }}</div>@endif
</div>
@endsection
@push('scripts')
<script>
function toggleUser(id, btn) {
    fetch(btn.dataset.url, {method:'PATCH',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}})
    .then(r=>r.json()).then(d=>{ if(d.success){ btn.classList.toggle('btn-success',d.is_active); btn.classList.toggle('btn-danger',!d.is_active); btn.textContent=d.is_active?'Actif':'Inactif'; }});
}
</script>
@endpush
