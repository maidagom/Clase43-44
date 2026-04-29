<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class figura extends Model
{
    //
    protected $fillable = [
        'nombre',
        'imagen',
        'precio',
    ];
}
