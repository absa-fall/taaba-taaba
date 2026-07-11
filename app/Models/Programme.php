<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $fillable = [
        'titre', 'slug', 'description', 'type', 'image', 'actif'
    ];
}