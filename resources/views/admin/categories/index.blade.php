@extends('admin.layouts.app')
@section('title', 'Catégories')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center rounded mb-3">
    <h4 class="mb-0 fw-bold"><i class="bi bi-tags me-2 text-danger"></i>Catégories</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-crimson"><i class="bi bi-plus-lg me-1"></i>Nouvelle catégorie</a>
</div>
<div class="card">
    <div class="card-body py-2">
        <form method="GET"><input type="text" name="search" class="form-control" style="max-width:300px" placeholder="Rechercher..." value="{{ request('search') }}" data-instant-search></form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nom FR</th><th>Nom EN</th><th>Slug FR</th><th>Formations</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td><strong>{{ $cat->name_fr }}</strong></td>
                    <td>{{ $cat->name_en }}</td>
                    <td><code>{{ $cat->slug_fr }}</code></td>
                    <td><span class="badge bg-primary">{{ $cat->formations_count }}</span></td>
                    <td>
                        <button class="btn btn-sm {{ $cat->is_active ? 'btn-success' : 'btn-secondary' }}"
                            onclick="toggleCat({{ $cat->id }}, this)"
                            data-url="{{ route('admin.categories.toggle', $cat) }}">
                            {{ $cat->is_active ? 'Actif' : 'Inactif' }}
                        </button>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-sm btn-outline-danger" data-delete="{{ route('admin.categories.destroy', $cat) }}"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucune catégorie.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())<div class="card-footer">{{ $categories->links() }}</div>@endif
</div>
@endsection
@push('scripts')
<script>
function toggleCat(id, btn) {
    fetch(btn.dataset.url, { method:'PATCH', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}})
    .then(r=>r.json()).then(d=>{ if(d.success){ btn.classList.toggle('btn-success',d.is_active); btn.classList.toggle('btn-secondary',!d.is_active); btn.textContent=d.is_active?'Actif':'Inactif'; }});
}
</script>
@endpush
