<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Inscription | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:linear-gradient(135deg,#1a1a2e,#16213e);min-height:100vh;display:flex;align-items:center;padding:2rem 0;}.auth-card{border:none;border-radius:1rem;box-shadow:0 20px 60px rgba(0,0,0,.3);}.btn-crimson{background:#c0001a;color:#fff;border:none;}.btn-crimson:hover{background:#a00010;color:#fff;}</style>
</head>
<body>
<div class="container" style="max-width:480px">
    <div class="text-center mb-4"><h2 class="text-white fw-bold"><i class="bi bi-mortarboard-fill text-danger me-2"></i>FormaPro</h2></div>
    <div class="card auth-card p-4">
        <h4 class="fw-bold mb-4 text-center">Créer un compte</h4>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Nom complet *</label><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required><div class="invalid-feedback">@error('name'){{ $message }}@enderror</div></div>
            <div class="mb-3"><label class="form-label fw-semibold">Email *</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required><div class="invalid-feedback">@error('email'){{ $message }}@enderror</div></div>
            <div class="mb-3"><label class="form-label">Téléphone</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}"></div>
            <div class="mb-3"><label class="form-label fw-semibold">Mot de passe *</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required><div class="invalid-feedback">@error('password'){{ $message }}@enderror</div></div>
            <div class="mb-4"><label class="form-label fw-semibold">Confirmer le mot de passe *</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button type="submit" class="btn btn-crimson w-100 fw-bold">Créer mon compte</button>
        </form>
        <hr><p class="text-center text-muted mb-0 small">Déjà inscrit ? <a href="{{ route('login') }}" class="text-danger fw-semibold">Se connecter</a></p>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</body>
</html>
