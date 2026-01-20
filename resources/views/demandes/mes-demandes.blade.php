<x-app-layout>
    <div class="p-6 bg-white border-b border-gray-200">
        <h1 class="text-2xl font-semibold mb-4">Nouvelle demande de profil</h1>

        <ul class="list-disc list-inside mt-4">
            <li><strong>Utilisateur ID :</strong> {{ $demande->iduser }}</li>
            <li><strong>Type de Profil :</strong> {{ $demande->type_profil }}</li>
            <li><strong>Date de la Demande :</strong> {{ $demande->created_at->format('d/m/Y H:i') }}</li>
        </ul>

        <p class="mt-4">Veuillez examiner cette demande dans le panneau d'administration.</p>

    </div>
</x-app-layout>