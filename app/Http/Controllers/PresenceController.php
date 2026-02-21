<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresenceController extends Controller
{
    // -------------------------------
    // Pour les enseignants : lister les matières
    // -------------------------------
    public function index(Request $request)
    {
        $matiere_id = $request->matiere_id;
        $matiere = Matiere::findOrFail($matiere_id);

        // Étudiants de la classe de cette matière
        
        $etudiants = $matiere->classe->etudiants;

        return view('enseignant.presences.index', compact('matiere', 'etudiants'));
    }
    // -------------------------------
    // Afficher la prise de présence pour une matière
    // -------------------------------
    public function create($matiere_id)
    {
        $matiere = Matiere::findOrFail($matiere_id);
        $etudiants = $matiere->classe->etudiants; // Relation classe->etudiants

        return view('enseignant.presences.create', compact('matiere', 'etudiants'));
    }

    // -------------------------------
    // Enregistrer les présences
    // -------------------------------
    public function store(Request $request)
    {
        $matiere_id = $request->matiere_id;
        $classe_id = $request->classe_id;
        $statuses = $request->statuses;

        foreach ($statuses as $etudiant_id => $statut) {
            \App\Models\Presence::updateOrCreate(
                [
                    'etudiant_id' => $etudiant_id,
                    'matiere_id' => $matiere_id,
                    'date' => now()->format('Y-m-d')
                ],
                [
                    'classe_id' => $classe_id,
                    'statut' => $statut
                ]
            );
        }

        return redirect()->back()->with('success', 'Présences enregistrées avec succès.');
    }
    // -------------------------------
    // Pour les étudiants : voir leurs propres présences
    // -------------------------------
    public function mesPresences()
    {
        $etudiant_id = Auth::id();
        $presences = Presence::where('etudiant_id', $etudiant_id)
            ->with('matiere')
            ->get();

        return view('presences.moi', compact('presences'));
    }
}
