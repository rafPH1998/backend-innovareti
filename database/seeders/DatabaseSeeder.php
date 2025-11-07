<?php

namespace Database\Seeders;

use App\Models\ExpenseType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        User::create([
            'name' => 'Gestor', 
            'email' => 'manager@example.com', 
            'password' => Hash::make('password'), 'role' => 'manager'
        ]);

        User::create([
            'name' => 'Funcionario', 
            'email' => 'employee@example.com', 
            'password' => Hash::make('password'), 
            'role' => 'employee'
        ]);

        $types = ['Transporte', 'Alimentação', 'Hospedagem', 'Material de Escritório', 'Outros'];
        
        foreach ($types as $t) {
            ExpenseType::create(['name' => $t]);
        }
    }
}
