<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nombre' => 'Administrador',
            'email' => 'admin@zojo.test',
            'password_hash' => 'Admin12345',   
            'rol' => 'administrador',
        ]);

        User::create([
            'nombre' => 'Operador',
            'email' => 'operador@zojo.test',
            'password_hash' => 'Operador12345',
            'rol' => 'operador',
        ]);

        $this->call(ProductoSeeder::class);
    }
}