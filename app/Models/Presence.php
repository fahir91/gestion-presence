<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    //
     

    // ------------------------------
    // CHAMPS REMPLISSABLES
    // ------------------------------
    protected $fillable = [
        'etudiant_id',   // ID de l'étudiant
        'classe_id',     // ID de la classe
        'matiere_id',    // ID de la matière
        'date',          // Date de la présence
        'statut',        // 'present', 'absent', 'justifie'
    ];

    // ------------------------------
    // RELATIONS
    // ------------------------------

    // L'étudiant concerné
    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    // La classe concernée
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    // La matière concernée
    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'matiere_id');
    }
}
