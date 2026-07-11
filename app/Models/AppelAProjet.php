<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppelAProjet extends Model
{
    protected $table = 'appel_a_projets';

    protected $fillable = [
        'titre', 'slug', 'description', 'date_debut', 'date_limite', 'actif'
    ];

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }
}