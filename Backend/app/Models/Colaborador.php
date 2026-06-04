<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str; // <-- Agregamos esto

class Colaborador extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $connection = 'mongodb';
    protected $collection = 'colaboradores';
    protected $guarded = [];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // SOBREESCRIBIMOS EL MÉTODO DE SANCTUM
    // Esto crea el token manualmente y evita el choque de tipos con SQL
    public function createToken(string $name, array $abilities = ['*'], \DateTimeInterface $expiresAt = null)
    {
        $plainTextToken = Str::random(40);

        $token = $this->tokens()->create([
            'name' => $name,
            'token' => hash('sha256', $plainTextToken),
            'abilities' => $abilities,
            'expires_at' => $expiresAt,
        ]);

        // Devolvemos un objeto genérico con lo que Vue necesita
        return (object) [
            'accessToken' => $token,
            'plainTextToken' => $token->getKey().'|'.$plainTextToken
        ];
    }
}
