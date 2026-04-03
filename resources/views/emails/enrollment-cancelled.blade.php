<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;}.container{max-width:600px;margin:0 auto;background:#fff;border-radius:10px;overflow:hidden;}.header{background:linear-gradient(135deg,#dc3545,#b02a37);color:#fff;padding:30px;text-align:center;}.content{padding:30px;}.footer{background:#f4f6f9;padding:15px;text-align:center;font-size:12px;color:#999;}</style></head>
<body><div class="container">
    <div class="header"><h1 style="margin:0">❌ Inscription annulée</h1></div>
    <div class="content">
        <h2>Bonjour {{ $enrollment->user->name }},</h2>
        <p>Votre inscription <strong>{{ $enrollment->reference }}</strong> à la formation <strong>{{ $enrollment->session->formation->title_fr }}</strong> a été annulée.</p>
        <p>Pour plus d'informations, contactez notre équipe.</p>
        <p>Vous pouvez vous inscrire à d'autres sessions disponibles sur notre plateforme.</p>
        <a href="{{ url('/fr/formations') }}" style="background:#c0001a;color:#fff;padding:12px 30px;border-radius:5px;text-decoration:none;display:inline-block;margin-top:15px;">Voir les formations</a>
    </div>
    <div class="footer">© {{ date('Y') }} FormaPro.</div>
</div></body></html>
