<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invitation membre ED-SDI</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{font-size:17px;font-family:'Figtree',sans-serif;background:#f4f7f2;color:#111827}
        body{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem}
        .card{background:#fff;border:1px solid #dfe8dc;border-radius:.875rem;box-shadow:0 4px 24px rgba(0,0,0,.07);width:100%;max-width:30rem;padding:2.5rem 2rem}
        .brand{display:flex;align-items:center;gap:.875rem;margin-bottom:2rem}
        .brand img{height:3rem;width:3rem;border-radius:.5rem;object-fit:contain}
        .brand-text p:first-child{font-size:.75rem;font-weight:700;color:#388E24}
        .brand-text p:last-child{font-size:1rem;font-weight:700;color:#111827}
        h1{font-size:1.5rem;font-weight:700;color:#111827;margin-bottom:.5rem}
        .sub{font-size:.9375rem;color:#6b7280;margin-bottom:1.75rem}
        .form-group{margin-bottom:1.1rem}
        label{display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.35rem}
        input[type=text],input[type=file]{width:100%;padding:.65rem .875rem;border:1px solid #d1d5db;border-radius:.5rem;font-size:.9375rem;outline:none;transition:border .15s}
        input:focus{border-color:#388E24;box-shadow:0 0 0 3px rgba(56,142,36,.15)}
        .err{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:.65rem .875rem;border-radius:.5rem;font-size:.875rem;margin-bottom:1.1rem}
        .info{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:.75rem 1rem;border-radius:.5rem;font-size:.875rem;margin-bottom:1.25rem}
        button[type=submit]{width:100%;padding:.75rem;background:#388E24;color:#fff;border:none;border-radius:.5rem;font-size:1rem;font-weight:700;cursor:pointer}
        button[type=submit]:hover{background:#2E8B22}
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <img src="https://service-attestation-ed-sdi.epac-uac-optica-chapter.bj/logo-edsi.png" alt="ED-SDI">
            <div class="brand-text"><p>ED-SDI</p><p>Invitation membre</p></div>
        </div>

        <h1>Rejoindre l'equipe</h1>
        <p class="sub">Bonjour <strong>{{ $membre->user->name }}</strong>, completez votre profil pour apparaitre sur le site vitrine.</p>

        <div class="info">
            Vous avez ete invite en tant que : <strong>{{ $membre->poste }}</strong><br>
            Vous pouvez modifier votre poste et ajouter votre photo.
        </div>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('membres.accepter', $token) }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Poste *</label>
                <input type="text" name="poste" value="{{ old('poste', $membre->poste) }}" required>
            </div>
            <div class="form-group">
                <label>Photo de profil (optionnel)</label>
                <input type="file" name="photo" accept="image/jpg,image/jpeg,image/png" style="padding:.4rem;">
                <p style="font-size:.8125rem;color:#9ca3af;margin-top:.35rem;">JPG ou PNG, max 3 Mo.</p>
            </div>
            <button type="submit">Accepter et rejoindre</button>
        </form>
    </div>
</body>
</html>
