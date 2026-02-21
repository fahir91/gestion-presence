<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =============================
    // LISTE DES ÉTUDIANTS
    // =============================
    public function indexEtudiants()
    {
        $etudiants = User::where('role', 'etudiant')->with('presences', 'classe')->get();
        return view('admin.etudiants', compact('etudiants')); // ← nouvelle vue admin
    }

    // =============================
    // LISTE DES ENSEIGNANTS
    // =============================
    public function indexEnseignants()
    {
        $enseignants = User::where('role', 'enseignant')->get();
        return view('admin.enseignants', compact('enseignants')); // ← nouvelle vue admin
    }

    // =============================
    // FORMULAIRE CRÉATION
    // =============================
    public function create()
    {
        return view('admin.users.create');
    }

    // =============================
    // ENREGISTRER UTILISATEUR
    // =============================
    public function store(Request $request)
    {

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required|in:etudiant,enseignant,admin',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'classe_id' => $request->classe_id,  // ← ajoute cette ligne
        ]);

        return redirect()->back()->with('success', 'Utilisateur créé avec succès');
    }

    // =============================
    // SUPPRIMER
    // =============================
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Utilisateur supprimé');
    }
}
