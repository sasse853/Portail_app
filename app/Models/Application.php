<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'url',
        'icone',
        'categorie',

    ];
}
