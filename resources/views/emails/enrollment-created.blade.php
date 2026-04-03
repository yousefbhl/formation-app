<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;}.container{max-width:600px;margin:0 auto;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.1);}.header{background:linear-gradient(135deg,#1a1a2e,#c0001a);color:#fff;padding:30px;text-align:center;}.content{padding:30px;}.info-box{background:#f8f9fa;border-left:4px solid #c0001a;padding:15px;margin:20px 0;border-radius:0 5px 5px 0;}.footer{background:#f4f6f9;padding:15px;text-align:center;font-size:12px;color:#999;}</style></head>
<body><div class="container">
    <div class="header"><h1 style="margin:0">📋 Inscription reçue</h1></div>
    <div class="content">
        <h2>Bonjour {{ $enrollment->user->name }},</h2>
        <p>Votre inscription a été reçue et est en attente de confirmation.</p>
        <div class="info-box">
            <p style="margin:0"><strong>Formation :</strong> {{ $enrollment->session->formation->title_fr }}</p>
            <p style="margin:5px 0"><strong>Session :</strong> {{ $enrollment->session->start_date->format('d/m/Y') }} → {{ $enrollment->session->end_date->format('d/m/Y') }}</p>
            <p style="margin:5px 0"><strong>Référence :</strong> {{ $enrollment->reference }}</p>
            <p style="margin:5px 0 0"><strong>Statut :</strong> En attente de confirmation</p>
        </div>
        <p>Vous serez notifié par email lors de la confirmation de votre inscription.</p>
    </div>
    <div class="footer">© {{ date('Y') }} FormaPro.</div>
</div></body></html>
