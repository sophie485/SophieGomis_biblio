<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Emprunt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmpruntController extends Controller
{
    // 📌 Liste des emprunts de l'utilisateur connecté
    public function index()
    {
        $emprunts = Emprunt::with('livre')
            ->where('user_id', Auth::id())
            ->get();

        return view('emprunts.index', compact('emprunts'));
    }

    // 📌 Formulaire création emprunt
    public function create(Request $request)
    {
        // livres disponibles (non empruntés)
        $livres = Livre::whereDoesntHave('emprunts', function ($q) {
            $q->where('retourne', false);
        })->get();

        $selectedLivre = $request->livre_id;

        return view('emprunts.create', compact('livres', 'selectedLivre'));
    }

    // 📌 Enregistrer un emprunt
    public function store(Request $request)
    {
        $request->validate([
            'livre_id' => 'required|exists:livres,id',
        ]);

        // ❌ Empêcher double emprunt
        $dejaEmprunte = Emprunt::where('livre_id', $request->livre_id)
            ->where('retourne', false)
            ->exists();

        if ($dejaEmprunte) {
            return back()->with('error', 'Ce livre est déjà emprunté');
        }

        Emprunt::create([
            'livre_id' => $request->livre_id,
            'user_id' => Auth::id(),
            'date_emprunt' => now(),
            'date_retour_prevue' => now()->addDays(7),
            'retourne' => false,
        ]);

        return redirect('/emprunts')->with('success', 'Emprunt ajouté avec succès');
    }

    // 📌 Marquer comme retourné
    public function retour($id)
    {
        $emprunt = Emprunt::findOrFail($id);

        $emprunt->update([
            'retourne' => true
        ]);

        return redirect('/emprunts')->with('success', 'Livre retourné');
    }
}