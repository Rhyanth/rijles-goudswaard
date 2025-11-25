<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Eerst roles en permissions aanmaken
        $this->call([
            RoleAndPermissionSeeder::class,
            RouteSeeder::class,
            UserSeeder::class, // UserSeeder als laatste, zodat roles al bestaan
        ]);
    }
}
