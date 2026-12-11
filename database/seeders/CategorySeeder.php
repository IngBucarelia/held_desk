<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'name' => 'Soporte Técnico / Hardware',
                'slug' => 'soporte-tecnico-hardware',
                'description' => 'Incidencias relacionadas con equipos de cómputo, periféricos y componentes físicos.',
                'is_active' => true,
            ],
            [
                'name' => 'Software y Aplicaciones',
                'slug' => 'software-y-aplicaciones',
                'description' => 'Instalación, actualización y problemas con programas y aplicaciones corporativas.',
                'is_active' => true,
            ],
            [
                'name' => 'Redes y Conectividad',
                'slug' => 'redes-y-conectividad',
                'description' => 'Problemas de conexión a internet, VPN, red local y servicios de red.',
                'is_active' => true,
            ],
            [
                'name' => 'Accesos y Contraseñas',
                'slug' => 'accesos-y-contrasenas',
                'description' => 'Solicitudes de acceso, restablecimiento de contraseñas y gestión de credenciales.',
                'is_active' => true,
            ],
            [
                'name' => 'Consultas Generales',
                'slug' => 'consultas-generales',
                'description' => 'Consultas, solicitudes de información y requerimientos que no encajan en las demás categorías.',
                'is_active' => true,
            ],
        ];

        foreach ($categorias as $categoria) {
            Category::firstOrCreate(
                ['name' => $categoria['name']],
                $categoria
            );
        }
    }
}
