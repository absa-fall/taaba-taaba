<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $fillable = [
        'appel_a_projet_id', 'nom', 'prenom', 'email', 'telephone',
        'nom_projet', 'description_projet', 'dossier_projet', 'cv', 'statut'
    ];

    public function appelAProjet()
    {
        return $this->belongsTo(AppelAProjet::class);
    }
}