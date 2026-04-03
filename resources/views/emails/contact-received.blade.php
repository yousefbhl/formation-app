<!DOCTYPE html><html><head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;}.container{max-width:600px;margin:0 auto;background:#fff;border-radius:10px;overflow:hidden;}.header{background:#1a1a2e;color:#fff;padding:20px 30px;}.content{padding:30px;}.info-box{background:#f8f9fa;padding:15px;border-radius:5px;margin:15px 0;}</style></head>
<body><div class="container">
    <div class="header"><h2 style="margin:0">📨 Nouveau message de contact</h2></div>
    <div class="content">
        <div class="info-box">
            <p><strong>Nom :</strong> {{ $contact->name }}</p>
            <p><strong>Email :</strong> {{ $contact->email }}</p>
            <p><strong>Téléphone :</strong> {{ $contact->phone ?? '—' }}</p>
            <p><strong>Sujet :</strong> {{ $contact->subject }}</p>
        </div>
        <p><strong>Message :</strong></p>
        <blockquote style="border-left:3px solid #c0001a;padding-left:15px;color:#666;">{{ $contact->message }}</blockquote>
        <a href="{{ route('admin.contacts.show', $contact) }}" style="background:#c0001a;color:#fff;padding:10px 20px;border-radius:5px;text-decoration:none;">Voir dans l'admin</a>
    </div>
</div></body></html>
