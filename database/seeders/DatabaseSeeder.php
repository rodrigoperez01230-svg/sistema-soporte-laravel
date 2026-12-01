<?php

namespace Database\Seeders;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Crea las cuentas de demostracion y algunas solicitudes de ejemplo.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@soporte.test'],
            [
                'name' => 'Administrador del Sistema',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        $docente = User::firstOrCreate(
            ['email' => 'docente@soporte.test'],
            [
                'name' => 'Docente Demo',
                'password' => 'password',
                'role' => 'user',
            ]
        );

        $estudiante = User::firstOrCreate(
            ['email' => 'estudiante@soporte.test'],
            [
                'name' => 'Estudiante Demo',
                'password' => 'password',
                'role' => 'user',
            ]
        );

        if (SupportTicket::query()->exists()) {
            return;
        }

        $docente->supportTickets()->createMany([
            [
                'title' => 'El proyector del aula 204 no enciende',
                'description' => 'Al conectar el proyector a la corriente no muestra imagen ni responde al boton de encendido. Se probaron dos cables distintos.',
                'category' => 'hardware',
                'priority' => 'alta',
                'status' => 'pendiente',
            ],
            [
                'title' => 'No puedo acceder al aula virtual',
                'description' => 'Al ingresar mis credenciales la plataforma devuelve un mensaje de sesion expirada. Ocurre desde el lunes.',
                'category' => 'software',
                'priority' => 'media',
                'status' => 'en_proceso',
            ],
        ]);

        $estudiante->supportTickets()->createMany([
            [
                'title' => 'Sin conexion wifi en la biblioteca',
                'description' => 'La red institucional aparece en la lista pero no completa la conexion. Afecta a varios companeros de la misma sala.',
                'category' => 'red',
                'priority' => 'alta',
                'status' => 'en_proceso',
            ],
            [
                'title' => 'La impresora del laboratorio imprime borroso',
                'description' => 'Las hojas salen con lineas horizontales. Ya se cambio el toner sin resultado.',
                'category' => 'hardware',
                'priority' => 'baja',
                'status' => 'pendiente',
            ],
            [
                'title' => 'Error al subir tareas en formato PDF',
                'description' => 'El formulario de entrega rechaza archivos PDF de menos de 2 MB indicando un formato no valido.',
                'category' => 'software',
                'priority' => 'media',
                'status' => 'resuelto',
            ],
            [
                'title' => 'Restablecer contrasena del correo institucional',
                'description' => 'Olvide la contrasena y el enlace de recuperacion no llega al correo alterno.',
                'category' => 'otros',
                'priority' => 'media',
                'status' => 'resuelto',
            ],
        ]);
    }
}
