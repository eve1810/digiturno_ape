<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Coordinador extends Model
{
    protected $table    = 'coordinadores';
    protected $fillable = ['nombre', 'correo', 'password', 'activo'];
    protected $hidden   = ['password'];

    public function verificarPassword(string $password): bool
    {
        return Hash::check($password, $this->password);
    }
}
