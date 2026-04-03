<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg,#1a1a2e,#16213e); min-height:100vh; display:flex; align-items:center; }
        .btn-crimson { background:#c0001a; color:#fff; border:none; }
    </style>
</head>
<body>
<div class="container" style="max-width:420px">
    <div class="card p-4 border-0 rounded-3 shadow-lg">
        <h4 class="fw-bold mb-3">Mot de passe oublié</h4>
        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-crimson w-100">Envoyer le lien</button>
        </form>
        <p class="text-center mt-3 mb-0"><a href="{{ route('login') }}">← Retour</a></p>
    </div>
</div>
</body>
</html>