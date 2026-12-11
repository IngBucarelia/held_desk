<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolAdmin = Role::where('slug', 'admin')->first();

        User::firstOrCreate(
            ['email' => 'admin@heldesk.local'],
            [
                'name'     => 'Administrador del Sistema',
                'password' => Hash::make('password'),
                'role_id'  => $rolAdmin?->id,
            ]
        );
    }
}
