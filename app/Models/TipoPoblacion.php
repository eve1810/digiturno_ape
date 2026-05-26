<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPoblacion extends Model
{
    protected $table = 'tipos_poblacion';

    protected $fillable = ['nombre', 'prefijo', 'descripcion', 'activo'];

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
