<x-app-layout>
        <div class="container">
        <div class="header">
            <h1 style="margin: 0;">🎭 Nouvelle demande de profil</h1>
            <p style="margin: 10px 0 0 0;">Festival Calé Sons 2026</p>
        </div>
        
        <div class="content">
            <div class="field">
                <div class="label">Type de profil demandé :</div>
                <div class="value">{{ ucfirst($demande->type_profil) }}</div>
            </div>

            <div class="field">
                <div class="label">Utilisateur :</div>
                <div class="value">
                    {{ $demande->user->firstname }} {{ $demande->user->lastname }}<br>
                    Email: {{ $demande->user->email }}<br>
                    Téléphone: {{ $demande->user->phone ?? 'Non renseigné' }}
                </div>
            </div>

            @if($demande->domaine_competence)
            <div class="field">
                <div class="label">Domaine de compétence :</div>
                <div class="value">{{ $demande->domaine_competence }}</div>
            </div>
            @endif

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
        </div>

        <div class="footer">
            <p>Cette demande doit être traitée via le client lourd d'administration</p>
            <p>Festival Calé Sons - Terres de Légendes 2026</p>
        </div>
    </div>
</x-app-layout>