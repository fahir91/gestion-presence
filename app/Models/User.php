<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role', 'classe_id'];

    // Relation pour un étudiant
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    // Relation pour un enseignant
    public function matieres()
    {
        return $this->hasMany(Matiere::class, 'enseignant_id');
    }

    // Relation pour les présences
    public function presences()
    {
        return $this->hasMany(Presence::class, 'etudiant_id');
    }

    public function indexEtudiants()
    {
        $etudiants = User::where('role', 'etudiant')->with('presences')->get();
        return view('etudiant.dashboard', compact('etudiants'));
    }
}
