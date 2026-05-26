<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ventanilla extends Model
{
    protected $table = 'ventanillas';

    protected $fillable = ['nombre', 'numero', 'activa'];

    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }
}
