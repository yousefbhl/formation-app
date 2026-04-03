@extends('admin.layouts.app')
@section('title', 'Formations')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center rounded mb-3">
    <h4 class="mb-0 fw-bold"><i class="bi bi-book me-2 text-danger"></i>Formations</h4>
    <a href="{{ route('admin.formations.create') }}" class="btn btn-crimson"><i class="bi bi-plus-lg me-1"></i>Nouvelle formation</a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}" data-instant-search>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name_fr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    @foreach($statuses as $s)
                    <option value="{{ $s->value }}" {{ request('status') === $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Formation</th><th>Catégorie</th><th>Prix</th><th>Niveau</th><th>Statut</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($formations as $f)
                <tr>
                    <td>
                        <strong>{{ $f->title_fr }}</strong>
                        <br><small class="text-muted">{{ $f->title_en }}</small>
                    </td>
                    <td><span class="badge bg-light text-dark">{{ $f->category->name_fr }}</span></td>
                    <td>{{ format_price($f->price) }}</td>
                    <td>{{ $f->level->label() }}</td>
                    <td>
                        <select class="form-select form-select-sm w-auto" data-status-url="{{ route('admin.formations.status', $f->id) }}">
                            @foreach(\App\Enums\FormationStatus::cases() as $s)
                            <option value="{{ $s->value }}" {{ $f->status === $s ? 'selected' : '' }}>{{ $s->label() }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><small>{{ $f->created_at->format('d/m/Y') }}</small></td>
                    <td class="text-end">
                        <a href="{{ route('admin.formations.edit', $f) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-sm btn-outline-danger" data-delete="{{ route('admin.formations.destroy', $f) }}"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucune formation trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($formations->hasPages())
    <div class="card-footer">{{ $formations->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
