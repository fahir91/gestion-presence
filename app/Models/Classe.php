<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $fillable = ['nom'];

    // Étudiants : un étudiant = une seule classe
    public function etudiants()
    {
        return $this->hasMany(User::class)->where('role', 'etudiant');
    }

    // Matières associées à cette classe
    public function matieres()
    {
        return $this->hasMany(Matiere::class, 'classe_id');
    }
}
