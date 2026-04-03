<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Connexion | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:linear-gradient(135deg,#1a1a2e,#16213e);min-height:100vh;display:flex;align-items:center;}.auth-card{border:none;border-radius:1rem;box-shadow:0 20px 60px rgba(0,0,0,.3);}.btn-crimson{background:#c0001a;color:#fff;border:none;}.btn-crimson:hover{background:#a00010;color:#fff;}</style>
</head>
<body>
<div class="container" style="max-width:420px">
    <div class="text-center mb-4"><h2 class="text-white fw-bold"><i class="bi bi-mortarboard-fill text-danger me-2"></i>FormaPro</h2></div>
    <div class="card auth-card p-4">
        <h4 class="fw-bold mb-4 text-center">Connexion</h4>
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus><div class="invalid-feedback">@error('email'){{ $message }}@enderror</div></div>
            <div class="mb-3"><label class="form-label fw-semibold">Mot de passe</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required></div>
            <div class="d-flex justify-content-between mb-3">
                <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Se souvenir</label></div>
                <a href="{{ route('password.request') }}" class="small text-danger">Mot de passe oublié ?</a>
            </div>
            <button type="submit" class="btn btn-crimson w-100 fw-bold">Se connecter</button>
        </form>
        <hr><p class="text-center text-muted mb-0 small">Pas de compte ? <a href="{{ route('register') }}" class="text-danger fw-semibold">S'inscrire</a></p>
    </div>
    <p class="text-center mt-3"><a href="{{ url('/fr') }}" class="text-white-50 small">← Retour au site</a></p>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</body>
</html>
