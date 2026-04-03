@extends('admin.layouts.app')
@section('title', 'Message')
@section('content')
<div class="page-header rounded mb-3"><h4 class="mb-0 fw-bold">Message de {{ $contact->name }}</h4></div>
<div class="card" style="max-width:700px">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nom</dt><dd class="col-sm-9">{{ $contact->name }}</dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></dd>
            <dt class="col-sm-3">Téléphone</dt><dd class="col-sm-9">{{ $contact->phone ?? '—' }}</dd>
            <dt class="col-sm-3">Sujet</dt><dd class="col-sm-9">{{ $contact->subject }}</dd>
            <dt class="col-sm-3">Date</dt><dd class="col-sm-9">{{ $contact->created_at->format('d/m/Y H:i') }}</dd>
            <dt class="col-sm-3">Message</dt><dd class="col-sm-9"><div class="p-3 bg-light rounded">{{ $contact->message }}</div></dd>
        </dl>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
        <a href="mailto:{{ $contact->email }}" class="btn btn-crimson ms-2"><i class="bi bi-reply me-1"></i>Répondre</a>
    </div>
</div>
@endsection
