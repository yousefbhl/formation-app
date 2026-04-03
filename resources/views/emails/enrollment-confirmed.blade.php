<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;}.container{max-width:600px;margin:0 auto;background:#fff;border-radius:10px;overflow:hidden;}.header{background:linear-gradient(135deg,#198754,#146c43);color:#fff;padding:30px;text-align:center;}.content{padding:30px;}.info-box{background:#f8f9fa;border-left:4px solid #198754;padding:15px;margin:20px 0;border-radius:0 5px 5px 0;}.footer{background:#f4f6f9;padding:15px;text-align:center;font-size:12px;color:#999;}</style></head>
<body><div class="container">
    <div class="header"><h1 style="margin:0">✅ Inscription confirmée !</h1></div>
    <div class="content">
        <h2>Félicitations {{ $enrollment->user->name }},</h2>
        <p>Votre inscription a été <strong>confirmée</strong> !</p>
        <div class="info-box">
            <p style="margin:0"><strong>Formation :</strong> {{ $enrollment->session->formation->title_fr }}</p>
            <p style="margin:5px 0"><strong>Début :</strong> {{ $enrollment->session->start_date->format('d/m/Y à H:i') }}</p>
            <p style="margin:5px 0"><strong>Fin :</strong> {{ $enrollment->session->end_date->format('d/m/Y à H:i') }}</p>
            <p style="margin:5px 0"><strong>Mode :</strong> {{ $enrollment->session->mode->label() }}</p>
            @if($enrollment->session->meeting_link)<p style="margin:5px 0 0"><strong>Lien :</strong> <a href="{{ $enrollment->session->meeting_link }}">Rejoindre la session</a></p>@endif
            @if($enrollment->session->city)<p style="margin:5px 0 0"><strong>Ville :</strong> {{ $enrollment->session->city }}</p>@endif
        </div>
        <p>Préparez-vous et soyez ponctuel(le). Bonne formation !</p>
    </div>
    <div class="footer">© {{ date('Y') }} FormaPro.</div>
</div></body></html>
