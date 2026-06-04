<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Colaborador;
use App\Models\Servicio;
use App\Models\Transaccion;
use App\Models\Mensaje; // <-- Agregamos el modelo de Mensaje
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Obtenemos a Eduardo
        $colaborador = Colaborador::first();

        // Obtenemos sus servicios, transacciones y mensajes
        $servicios = Servicio::where('colaborador_id', $colaborador->_id)->get();
        $transacciones = Transaccion::where('colaborador_id', $colaborador->_id)->get();
        $mensajes = Mensaje::where('colaborador_id', $colaborador->_id)->get(); // <-- Buscamos los mensajes

        // Enviamos todo al frontend
        return response()->json([
            'perfil' => $colaborador,
            'servicios' => $servicios,
            'transacciones' => $transacciones,
            'mensajes' => $mensajes // <-- Lo sumamos a la respuesta
        ]);
    }
}