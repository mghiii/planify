<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        $adminExists = User::where('email', 'admin@planify.com')->exists();
        
        if (!$adminExists) {
            User::create([
                'name' => 'Administrateur',
                'email' => 'admin@planify.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
            
            $this->command->info('Compte admin créé avec succès!');
            $this->command->info('Email: admin@planify.com');
            $this->command->info('Password: admin123');
        } else {
            $this->command->info('Le compte admin existe déjà.');
        }
    }
}
