<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Colaborador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validamos que nos envíen email y password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Buscamos al colaborador por su correo
        $colaborador = Colaborador::where('email', $request->email)->first();

        // 3. Verificamos que exista y que la contraseña coincida
        if (! $colaborador || ! Hash::check($request->password, $colaborador->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        // 4. Creamos un token de acceso seguro
        $token = $colaborador->createToken('auth_token')->plainTextToken;

        // 5. Devolvemos el token y los datos del colaborador
        return response()->json([
            'mensaje' => 'Inicio de sesión exitoso',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'colaborador' => $colaborador
        ]);
    }

    public function register(Request $request)
    {
        // 1. Validamos todos los campos necesarios, incluyendo la contraseña
        $request->validate([
            'nombre_completo' => 'required|string',
            'email' => 'required|email|unique:colaboradores,email',
            'password' => 'required|string|min:8',
            'telefono' => 'required',
        ]);

        // 2. Creamos el colaborador con estado 'pendiente'
        $colaborador = Colaborador::create([
            'nombre_completo' => $request->nombre_completo,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'telefono' => $request->telefono,
            'birthdate' => $request->birthdate,
            'address' => $request->address,
            'gender' => $request->gender,
            'experience' => $request->experience,
            'nivel' => 'Bronce',
            'calificacion' => 5.0,
            'estado' => 'pendiente' // Estado inicial para bloqueo
        ]);

        $token = $colaborador->createToken('auth_token');
        
        return response()->json([
            'access_token' => $token->plainTextToken,
            'colaborador' => $colaborador
        ], 201);
    }
    
    public function logout(Request $request)
    {
        // Eliminamos el token actual
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'mensaje' => 'Sesión cerrada correctamente'
        ]);
    }
}