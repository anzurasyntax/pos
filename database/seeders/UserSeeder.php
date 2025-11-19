<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'anzurasyntax',
            'name'     => 'Anzura Syntax',
            'email'    => 'anzurasyntax@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}
