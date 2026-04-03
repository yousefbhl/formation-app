@extends('admin.layouts.app')
@section('title', 'Articles')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center rounded mb-3">
    <h4 class="mb-0 fw-bold"><i class="bi bi-newspaper me-2 text-danger"></i>Articles</h4>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-crimson"><i class="bi bi-plus-lg me-1"></i>Nouvel article</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Titre</th><th>Catégorie</th><th>Auteur</th><th>Statut</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($posts as $p)
                <tr>
                    <td><strong>{{ $p->title_fr }}</strong><br><small class="text-muted">{{ $p->title_en }}</small></td>
                    <td><span class="badge bg-light text-dark">{{ $p->category->name_fr }}</span></td>
                    <td>{{ $p->author->name }}</td>
                    <td>{!! status_badge($p->status, 'formation') !!}</td>
                    <td><small>{{ $p->created_at->format('d/m/Y') }}</small></td>
                    <td class="text-end">
                        <a href="{{ route('admin.posts.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-sm btn-outline-danger" data-delete="{{ route('admin.posts.destroy', $p) }}"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucun article.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($posts->hasPages())<div class="card-footer">{{ $posts->links() }}</div>@endif
</div>
@endsection
