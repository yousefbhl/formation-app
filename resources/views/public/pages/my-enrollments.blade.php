@extends('public.layouts.app')
@section('title', seo_title(__('enrollments.my')))
@section('content')
<div class="bg-light py-4 border-bottom"><div class="container"><h1 class="fw-bold mb-0">{{ __('enrollments.my') }}</h1></div></div>
<div class="container py-5">
    <div class="table-responsive">
        <table class="table table-hover bg-white rounded shadow-sm">
            <thead><tr><th>{{ __('enrollments.reference') }}</th><th>Formation</th><th>Session</th><th>{{ __('enrollments.status') }}</th><th>Date</th></tr></thead>
            <tbody>
                @forelse($enrollments as $e)
                <tr>
                    <td><code>{{ $e->reference }}</code></td>
                    <td>{{ $e->session->formation->getTitle() }}</td>
                    <td>{{ $e->session->start_date->format('d/m/Y') }}</td>
                    <td>{!! status_badge($e->status->value, 'enrollment') !!}</td>
                    <td><small>{{ $e->created_at->format('d/m/Y') }}</small></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">{{ app()->getLocale() === 'fr' ? 'Aucune inscription.' : 'No enrollments.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $enrollments->links() }}
</div>
@endsection
