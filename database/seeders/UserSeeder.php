<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@labpor.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'admin',
            'remember_token' => Str::random(10),
        ]);

        // Designer
        User::create([
            'name' => 'Ivet Designer',
            'email' => 'ivet@labpor.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'designer',
            'remember_token' => Str::random(10),
        ]);

        // Client
        User::create([
            'name' => 'Cliente Test',
            'email' => 'cliente@labpor.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'client', // Fixed role logic as per migration
            'remember_token' => Str::random(10),
        ]);

        // Operator
        User::create([
            'name' => 'Juan Operator',
            'email' => 'juan@labpor.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'operator', // Should confirm if role column handles this, assuming string from migration
            'remember_token' => Str::random(10),
        ]);
        
        // Maria Operator
         User::create([
            'name' => 'Maria Lopez',
            'email' => 'maria@labpor.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'operator',
            'remember_token' => Str::random(10),
        ]);
    }
}
