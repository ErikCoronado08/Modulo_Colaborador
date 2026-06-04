<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Laravel\Sanctum\Contracts\HasAbilities;

class PersonalAccessToken extends Model implements HasAbilities
{
    protected $connection = 'mongodb';
    protected $collection = 'personal_access_tokens';

    // Agregamos estas dos líneas para que Sanctum no se confunda
    protected $table = 'personal_access_tokens'; 
    protected $keyType = 'string';
    
    protected $guarded = [];

    

    // Le decimos a Laravel cómo manejar las fechas y arreglos
    protected $casts = [
        'abilities' => 'json',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relación polimórfica (Obligatoria para Sanctum)
    public function tokenable()
    {
        return $this->morphTo('tokenable');
    }

    // Funciones de permisos requeridas por la interfaz HasAbilities
    public function can($ability)
    {
        return in_array('*', $this->abilities) ||
               in_array($ability, $this->abilities);
    }

    public function cant($ability)
    {
        return ! $this->can($ability);
    }
}