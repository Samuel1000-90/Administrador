<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'Usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'correo', 'password_hash', 'id_rol'
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function rol()
    {
        return $this->belongsTo(Usuario::class, 'id_rol');
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
