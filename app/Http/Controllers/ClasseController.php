<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Matiere;
use App\Models\Presence;

class ClasseController extends Controller
{
    // Afficher la liste des classes
    public function index()
    {
        $classes = Classe::all();
        return view('classes.index', compact('classes'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('classes.create');
    }

    // Enregistrer une nouvelle classe
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Classe::create([
            'nom' => $request->nom
        ]);

        return redirect()->route('classes.index')
            ->with('success', 'Classe créée avec succès.');
    }

    // Afficher une classe spécifique
    public function show(Classe $classe)
    {
        return view('classes.show', compact('classe'));
    }

    // Formulaire pour modifier une classe
    public function edit($id)
    {
        $classe = Classe::findOrFail($id);
        return view('classes.edit', compact('classe'));
    }

    // Enregistrer les modifications
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $classe = Classe::findOrFail($id);
        $classe->update([
            'nom' => $request->nom
        ]);

        return redirect()->route('classes.index')
            ->with('success', 'Classe mise à jour avec succès.');
    }

    // Supprimer une classe
    public function destroy($id)
    {
        $classe = Classe::findOrFail($id);
        $classe->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Classe supprimée avec succès.');
    }
}
