<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Colaborador;
use App\Models\Servicio;
use App\Models\Transaccion;
use App\Models\Mensaje;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear el perfil de Eduardo (El colaborador actual)
        $eduardo = Colaborador::create([
            'nombre_completo' => 'Eduardo M.',
            'email' => 'eduardo@email.com',
            'password' => bcrypt('12345678'),
            'telefono' => '+52 55 1234 5678',
            'nivel' => 'Pro',
            'calificacion' => 4.9,
            'saldo_disponible' => 125250.00,
            'racha_dias' => 12,
            'especialidades' => ['Limpieza', 'Plomería', 'Electricidad'],
            'estado' => 'Activo'
        ]);

        // 2. Crear Servicios para el Historial y Agenda
        Servicio::create([
            'folio' => '#JB-5001',
            'colaborador_id' => $eduardo->_id,
            'cliente' => 'Carlos Mendoza',
            'servicio' => 'Plomería',
            'fecha' => '2026-06-15 12:30:00',
            'estatus' => 'Completado',
            'metodo_pago' => 'Transferencia',
            'monto' => 12500.00
        ]);

        Servicio::create([
            'folio' => '#JB-5002',
            'colaborador_id' => $eduardo->_id,
            'cliente' => 'Elena Ramírez',
            'servicio' => 'Limpieza Profunda',
            'fecha' => '2026-06-16 09:00:00',
            'estatus' => 'Pendiente',
            'metodo_pago' => 'Stripe',
            'monto' => 3200.00
        ]);

        // 3. Crear Transacciones para la Billetera
        Transaccion::create([
            'folio_servicio' => '#JB-1001',
            'colaborador_id' => $eduardo->_id,
            'cliente' => 'Anna Míarez',
            'servicio' => 'Plomería',
            'fecha_transaccion' => '2026-06-01',
            'estado' => 'Completado',
            'monto' => 800.00, // Ganancia Neta
            'desgloses' => [
                'monto_bruto' => 1000.00,
                'comision' => 150.00,
                'impuestos' => 50.00
            ]
        ]);

        // 4. Crear Mensajes de prueba
        Mensaje::create([
            'colaborador_id' => $eduardo->_id,
            'cliente' => 'María García',
            'contenido' => '¡Hola María! Sí, voy llegando en unos 10 minutos.',
            'tipo' => 'enviado',
            'hora' => '10:18 AM'
        ]);
        
        echo "¡Base de datos MongoDB 'colaborador' creada y poblada con éxito!\n";
    }
}