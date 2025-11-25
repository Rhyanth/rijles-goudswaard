<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin gebruiker
        $admin = User::create([
            'name' => 'User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Test gebruiker met user rol
        $user = User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $user->assignRole('user');

        // Test gebruiker met moderator rol (optioneel)
        $bezoeker = User::create([
            'name' => 'bezoeker',
            'email' => 'bezoeker@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $bezoeker->assignRole('bezoeker');

        // Extra test gebruikers (optioneel)
        User::factory(5)->create()->each(function ($user) {
            $user->assignRole('user');
        });
    }
}
