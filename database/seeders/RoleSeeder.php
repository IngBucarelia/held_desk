<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::insert([
            [
                'name'        => 'Administrador',
                'slug'        => 'admin',
                'color_hex'   => '#111827',
                'description' => 'Acceso total al sistema: gestiona usuarios, tickets y configuración.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Colaborador',
                'slug'        => 'colaborador',
                'color_hex'   => '#3b82f6',
                'description' => 'Usuario que crea y da seguimiento a sus propios tickets de soporte.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Soporte Técnico',
                'slug'        => 'soporte_tecnico',
                'color_hex'   => '#059669',
                'description' => 'Atiende y resuelve los tickets asignados al área de soporte.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
