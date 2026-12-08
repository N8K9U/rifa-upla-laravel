<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Participante;
use App\Models\Premio;
use Illuminate\Support\Facades\Hash;

class RifaSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@upla.cl',
            'password' => Hash::make('1234'),
        ]);

        User::create([
            'name' => 'userupla',
            'email' => 'userupla@upla.cl',
            'password' => Hash::make('upla123'),
        ]);

        Participante::insert([
            ['nombre' => 'Universidad', 'apellido' => 'Playa Ancha', 'ciudad' => 'Valparaiso', 'categoria' => 'Grupo A', 'numero_rifa' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Juan', 'apellido' => 'Pérez', 'ciudad' => 'Viña del Mar', 'categoria' => 'Grupo B', 'numero_rifa' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Maria', 'apellido' => 'González', 'ciudad' => 'Quilpué', 'categoria' => 'Grupo A', 'numero_rifa' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Pedro', 'apellido' => 'Soto', 'ciudad' => 'Valparaiso', 'categoria' => 'Grupo C', 'numero_rifa' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Premio::insert([
            ['nombre' => 'Primer Premio', 'descripcion' => 'Notebook Gamer', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Segundo Premio', 'descripcion' => 'Audífonos Inalámbricos', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}