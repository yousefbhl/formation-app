<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;}.container{max-width:600px;margin:0 auto;background:#fff;border-radius:10px;overflow:hidden;}.header{background:linear-gradient(135deg,#0d6efd,#0a58ca);color:#fff;padding:30px;text-align:center;}.content{padding:30px;}.info-box{background:#e7f3ff;border-left:4px solid #0d6efd;padding:15px;margin:20px 0;border-radius:0 5px 5px 0;}</style></head>
<body><div class="container">
    <div class="header"><h1 style="margin:0">⏰ Rappel de session</h1></div>
    <div class="content">
        <p>Votre session commence demain !</p>
        <div class="info-box">
            <p style="margin:0"><strong>Formation :</strong> {{ $session->formation->title_fr }}</p>
            <p style="margin:5px 0"><strong>Date :</strong> {{ $session->start_date->format('d/m/Y à H:i') }}</p>
            <p style="margin:5px 0"><strong>Mode :</strong> {{ $session->mode->label() }}</p>
            @if($session->meeting_link)<p style="margin:5px 0 0"><strong>Lien :</strong> <a href="{{ $session->meeting_link }}">Rejoindre</a></p>@endif
            @if($session->city)<p style="margin:5px 0 0"><strong>Lieu :</strong> {{ $session->city }}</p>@endif
        </div>
        <p>Soyez prêt(e) et ponctuel(le). Bonne session !</p>
    </div>
</div></body></html>
