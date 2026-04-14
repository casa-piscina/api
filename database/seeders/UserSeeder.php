<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TypeUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminType = TypeUser::where('name', 'Admin')->first();
        $vendedorType = TypeUser::where('name', 'Vendedor')->first();
        $clienteType = TypeUser::where('name', 'Cliente')->first();

        User::create([
            'name' => 'João Pedro Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'type_user_id' => $adminType->id,
            'cpf' => '12345678901',
            'phone' => '1234567890',
            'cep' => '12345678',
            'address' => 'Rua dos Admins',
            'number' => '123',
        ]);

        User::factory()->count(5)->create([
            'type_user_id' => $vendedorType->id,
        ]);

        User::factory()->count(10)->create([
            'type_user_id' => $clienteType->id,
        ]);
    }
}