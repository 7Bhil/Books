<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class books extends Model
{
      protected $fillable = [
        'titre',
        'auteur',
        'image',
        'description',
        'fichier',
        'type',
    ];
}
