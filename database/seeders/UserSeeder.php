<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar usuário Colaborador
        User::create([
            'name' => 'João Silva',
            'email' => 'colaborador@example.com',
            'password' => Hash::make('password'),
            'role' => 'colaborador',
            'email_verified_at' => now(),
        ]);

        // Criar usuário Gestor
        User::create([
            'name' => 'Maria Santos',
            'email' => 'gestor@example.com',
            'password' => Hash::make('password'),
            'role' => 'gestor',
            'email_verified_at' => now(),
        ]);

        // Criar usuário RH
        User::create([
            'name' => 'Pedro Oliveira',
            'email' => 'rh@example.com',
            'password' => Hash::make('password'),
            'role' => 'rh',
            'email_verified_at' => now(),
        ]);
    }
}

