<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'vriananda22@gmail.com'],
            [
                'name' => 'Vincensius',
                'password' => Hash::make('SI4909Mantap!'),
                'role' => 'admin',
            ]
        );
    }
}