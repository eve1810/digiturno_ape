<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Asesor extends Model
{
    protected $table      = 'asesors';
    protected $primaryKey = 'id';
    public    $timestamps = true;

    protected $fillable = [
        'nombre', 'documento', 'ventanilla_id',
        'activo', 'jornada', 'ase_estado',
        'ase_correo', 'ase_password',
    ];

    protected $hidden = ['ase_password'];

    public function ventanilla()
    {
        return $this->belongsTo(Ventanilla::class, 'ventanilla_id');
    }

    public function verificarPassword(string $password): bool
    {
        return Hash::check($password, $this->ase_password);
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->nombre ?? $this->ase_correo ?? 'Asesor';
    }
}
