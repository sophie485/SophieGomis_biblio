<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livre;

class LivreController extends Controller
{
    // 📚 Liste + recherche
    public function index(Request $request)
    {
        $search = $request->search;

        $livres = Livre::where(function ($query) use ($search) {
                $query->where('titre', 'like', "%$search%")
                      ->orWhere('auteur', 'like', "%$search%")
                      ->orWhere('annee', 'like', "%$search%");
        })->get();

        return view('livres.index', compact('livres', 'search'));
    }

    // ➕ Formulaire ajout
    public function create()
    {
        return view('livres.create');
    }

    // 💾 Enregistrer livre (CORRIGÉ)
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'auteur' => 'required',
            'annee' => 'required',
        ]);

        Livre::create([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'annee' => $request->annee,
        ]);

        return redirect('/livres')->with('success', 'Livre ajouté');
    }

    // ✏ Modifier
    public function edit($id)
    {
        $livre = Livre::findOrFail($id);
        return view('livres.edit', compact('livre'));
    }

    // 🔄 Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required',
            'auteur' => 'required',
            'annee' => 'required',
        ]);

        $livre = Livre::findOrFail($id);

        $livre->update([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'annee' => $request->annee,
        ]);

        return redirect('/livres')->with('success', 'Livre modifié');
    }

    // ❌ Supprimer
    public function destroy($id)
    {
        $livre = Livre::findOrFail($id);
        $livre->delete();

        return redirect('/livres')->with('success', 'Livre supprimé');
    }
}