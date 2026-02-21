<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = ['nom', 'classe_id', 'enseignant_id'];

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function presences()
    {
        return $this->hasMany(Presence::class, 'matiere_id');
    }

    public function etudiants()
    {
        // Étudiants de la classe qui suit cette matière
        return $this->classe->etudiants();
    }
}
