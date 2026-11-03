<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'Usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = ['nome', 'senha'];
    protected $hidden = ['senha'];

    public function getAuthPassword(){
        return $this->senha;
    }

    public function getRememberTokenName()
    {
        return null;
    }

    protected function casts(): array
    {
        return ['senha' => 'hashed'];
    }
}
