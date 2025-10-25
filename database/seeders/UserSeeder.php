<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create one manager
        User::factory()->manager()->create([
            'name' => 'Manager Admin',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
        ]);


        User::factory()->user()->create([
            'name' => 'User One',
            'email' => 'user1@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create several regular users
        User::factory()->count(5)->user()->create();
    }
}
