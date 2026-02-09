<?php

namespace App\Http\Controllers\Web;

use App\Models\Avi;
use App\Models\Etatavi;
use App\Models\Manifestation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function store(Request $request, Manifestation $manifestation)
    {
        $user = Auth::user();

        $already = Avi::where('idmanifestation', $manifestation->idmanifestation)
            ->where('iduser', $user->id)
            ->exists();

        if ($already) {
            return back()->with('error', 'Vous avez déjà laissé un avis pour cet événement.');
        }

        $data = $request->validate([
            'note'        => ['required', 'integer', 'min:1', 'max:5'],
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        $idetat = Etatavi::where('libelleetat', 'en_attente')->value('idetat') ?? 1;

        Avi::create([
            'idetat'          => $idetat,
            'idmanifestation' => $manifestation->idmanifestation,
            'iduser'          => $user->id,
            'note'            => $data['note'],
            'commentaire'     => $data['commentaire'] ?? null,
        ]);

        return back()->with('success', 'Merci pour votre avis ! (Il sera visible une fois validé par nos équipes.)');
    }
}
