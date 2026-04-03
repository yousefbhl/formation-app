@extends('admin.layouts.app')
@section('title', 'Messages')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold"><i class="bi bi-envelope me-2 text-danger"></i>Messages reçus</h4></div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nom</th><th>Email</th><th>Sujet</th><th>Date</th><th>Lu</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($contacts as $c)
                <tr class="{{ !$c->is_read ? 'fw-semibold' : '' }}">
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ Str::limit($c->subject, 40) }}</td>
                    <td><small>{{ $c->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>{!! $c->is_read ? '<span class="badge bg-success">Lu</span>' : '<span class="badge bg-warning text-dark">Non lu</span>' !!}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.contacts.show', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <button class="btn btn-sm btn-outline-danger" data-delete="{{ route('admin.contacts.destroy', $c) }}"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucun message.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())<div class="card-footer">{{ $contacts->links() }}</div>@endif
</div>
@endsection
