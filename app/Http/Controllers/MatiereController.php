<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Classe;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $matieres = Matiere::with(['classe', 'enseignant'])->get();
        return view('matieres.index', compact('matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $classes = Classe::all();
        $enseignants = User::all();
        return view('matieres.create', compact('classes', 'enseignants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'           => 'required|string|max:255',
            'classe_id'     => 'required',
            'enseignant_id' => 'required',
        ]);

        Matiere::create([
            'nom'           => $request->nom,
            'classe_id'     => $request->classe_id,
            'enseignant_id' => $request->enseignant_id,
        ]);

        return redirect()->route('matieres.index')
            ->with('success', 'Matière créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function mesMatieres()
    {
        $user = Auth::user(); // enseignant connecté

        $matieres = Matiere::where('enseignant_id', $user->id)
            ->with('classe') // pour afficher le nom de la classe
            ->get();

        return view('enseignant.mesmatieres', compact('matieres'));
    }


    public function show(string $id)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        //  $classes = Classe::all();
        // $enseignants = User::all();
        // return view('matieres.edit', compact('matiere', 'classes', 'enseignants'));
        $matiere = Matiere::findOrFail($id);
        $classes = Classe::all();
        $enseignants = User::all();

        return view('matieres.edit', compact('matiere', 'classes', 'enseignants'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // $request->validate([
        //     'nom' => 'required|string|max:255',
        //     'classe_id' => 'required',
        //     'user_id' => 'required',
        // ]);

        // $matiere->update($request->all());

        // return redirect()->route('matieres.index')
        //     ->with('success', 'Matière mise à jour.');

        $request->validate([
            'nom' => 'required|string|max:255',
            'classe_id' => 'required',
            'user_id' => 'required',
        ]);

        $matiere = Matiere::findOrFail($id);
        $matiere->update($request->all());

        return redirect()->route('matieres.index')
            ->with('success', 'Matière mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        // $matiere->delete();

        // return redirect()->route('matieres.index')
        //     ->with('success', 'Matière supprimée.');

        $matiere = Matiere::findOrFail($id);
        $matiere->delete();

        return redirect()->route('matieres.index')
            ->with('success', 'Matière supprimée.');
    }
}
