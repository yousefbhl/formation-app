@extends('public.layouts.app')
@section('title', seo_title(__('contact.title')))
@section('content')
<div class="bg-light py-4 border-bottom"><div class="container"><h1 class="fw-bold mb-0">{{ __('contact.title') }}</h1></div></div>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div id="contact-success" class="alert alert-success d-none"></div>
                    <form id="contact-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-semibold">{{ __('contact.name') }} *</label><input type="text" name="name" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">{{ __('contact.email') }} *</label><input type="email" name="email" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label">{{ __('contact.phone') }}</label><input type="text" name="phone" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">{{ __('contact.subject') }} *</label><input type="text" name="subject" class="form-control" required></div>
                            <div class="col-12"><label class="form-label fw-semibold">{{ __('contact.message') }} *</label><textarea name="message" class="form-control" rows="5" required></textarea></div>
                        </div>
                        <div id="contact-errors" class="text-danger small mt-2"></div>
                        <button type="submit" class="btn btn-primary mt-3" id="contact-btn">
                            <span class="spinner-border spinner-border-sm d-none me-2" id="contact-spinner"></span>
                            {{ __('contact.send') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4 offset-lg-1">
            <h5 class="fw-bold mb-3">{{ app()->getLocale() === 'fr' ? 'Informations' : 'Info' }}</h5>
            <ul class="list-unstyled">
                <li class="mb-3"><i class="bi bi-envelope-fill text-danger me-3 fs-5"></i>contact@formapro.ma</li>
                <li class="mb-3"><i class="bi bi-telephone-fill text-danger me-3 fs-5"></i>+212 5XX-XXXXXX</li>
                <li class="mb-3"><i class="bi bi-geo-alt-fill text-danger me-3 fs-5"></i>Casablanca, Maroc</li>
                <li><i class="bi bi-clock-fill text-danger me-3 fs-5"></i>Lun-Ven: 9h-18h</li>
            </ul>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.getElementById('contact-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('contact-btn');
    const spinner = document.getElementById('contact-spinner');
    const errDiv = document.getElementById('contact-errors');
    const successDiv = document.getElementById('contact-success');
    btn.disabled = true; spinner.classList.remove('d-none'); errDiv.textContent = '';

    try {
        const res = await fetch('{{ route('public.contact.send', app()->getLocale()) }}', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value, 'Accept': 'application/json'},
            body: new FormData(this)
        });
        const data = await res.json();
        if (data.success) {
            successDiv.textContent = data.message;
            successDiv.classList.remove('d-none');
            this.reset();
        } else if (data.errors) {
            errDiv.textContent = Object.values(data.errors).flat().join(' | ');
        }
    } catch(err) {
        errDiv.textContent = '{{ __("contact.error") }}';
    } finally {
        btn.disabled = false; spinner.classList.add('d-none');
    }
});
</script>
@endpush
