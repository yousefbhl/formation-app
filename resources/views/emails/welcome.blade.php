<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;}.container{max-width:600px;margin:0 auto;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.1);}.header{background:linear-gradient(135deg,#1a1a2e,#c0001a);color:#fff;padding:30px;text-align:center;}.content{padding:30px;}.footer{background:#f4f6f9;padding:15px;text-align:center;font-size:12px;color:#999;}.btn{background:#c0001a;color:#fff;padding:12px 30px;border-radius:5px;text-decoration:none;display:inline-block;margin:20px 0;}</style></head>
<body><div class="container">
    <div class="header"><h1 style="margin:0">🎓 Bienvenue sur FormaPro</h1></div>
    <div class="content">
        <h2>Bonjour {{ $user->name }},</h2>
        <p>Votre compte a été créé avec succès sur la plateforme <strong>FormaPro</strong>.</p>
        <p>Vous pouvez maintenant :</p>
        <ul><li>Parcourir notre catalogue de formations</li><li>Vous inscrire aux sessions disponibles</li><li>Suivre vos inscriptions</li></ul>
        <a href="{{ url('/fr') }}" class="btn">Découvrir les formations</a>
        <p style="color:#999;font-size:13px;">Email : <strong>{{ $user->email }}</strong></p>
    </div>
    <div class="footer">© {{ date('Y') }} FormaPro. Tous droits réservés.</div>
</div></body></html>
