<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Nouvelle demande de profil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=BIZ+UDPGothic&display=swap" rel="stylesheet">
    <style>
        html {
            display: flex;
            height: 80%;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100%;
            height: 100%;
            display: flex;
            font-family: 'BIZ UDPGothic', sans-serif;
            background-color: #0E1016;
            margin: 0;
            padding: 0;
            color: #F9FAFB;
            justify-content: center;
            align-items: center;            
        }
        .container {
            width: 80vw;
            height: 100%;
            max-width: none;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            justify-items: center;
        }
        .card {
            background: #141824;
            border-radius: 12px;
            border: 1px solid #1F2933;
            padding: 24px;
        }
        .header-title {
            margin: 0;
            font-size: 20px;
            color: #F9FAFB;
        }
        .header-subtitle {
            margin: 4px 0 0 0;
            color: #9CA3AF;
            font-size: 13px;
        }
        .field {
            margin-bottom: 12px;
        }
        .label {
            font-weight: 600;
            color: #9CA3AF;
            font-size: 13px;
        }
        .value {
            margin-top: 4px;
            font-size: 14px;
            color: #E5E7EB;
        }
        .pill {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            background-color: #008DD5;
            color: #F9FAFB;
            font-size: 11px;
            font-weight: 600;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #9CA3AF;
            text-align: center;
        }
    </style>
</head>
    <body>
        <div class="container">
            <div class="card">
                <h1 class="header-title">🎵 Nouvelle demande de profil</h1>
                <p class="header-subtitle">Festival Cale Song 2026</p>

                <div class="field" style="margin-top:16px;">
                    <div class="label">Type de profil demandé :</div>
                    <div class="value">
                        <span class="pill">{{ ucfirst($demande->type_profil) }}</span>
                    </div>
                </div>

                <div class="field">
                    <div class="label">Utilisateur :</div>
                    <div class="value">
                        Nom: {{ $demande->user->last_name }}<br>
                        Prénom: {{ $demande->user->first_name }}<br>
                        Email : {{ $demande->user->email }}<br>
                        Téléphone : {{ $demande->user->phone ?? 'Non renseigné' }}
                    </div>
                </div>

                <div class="field">
                    <div class="label">Motivation :</div>
                    <div class="value">{{ $demande->motivation }}</div>
                </div>

                @if($demande->experience)
                <div class="field">
                    <div class="label">Expérience :</div>
                    <div class="value">{{ $demande->experience }}</div>
                </div>
                @endif

                <div class="field">
                    <div class="label">Date de la demande :</div>
                    <div class="value">{{ $demande->date_demande->format('d/m/Y à H:i') }}</div>
                </div>

                <div class="field">
                    <div class="label">ID de la demande :</div>
                    <div class="value">#{{ $demande->id }}</div>
                </div>

                <div class="footer">
                    <p>Cette demande doit être traitée via le client lourd d'administration.</p>
                    <p>Festival Cale Song – Terres de Légendes 2026</p>
                </div>
            </div>
        </div>
    </body>
</html>
