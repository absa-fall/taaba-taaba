<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjetIncube extends Model
{
    protected $fillable = [
        'nom_projet', 'porteur', 'description', 'temoignage', 'image', 'secteur'
    ];
}