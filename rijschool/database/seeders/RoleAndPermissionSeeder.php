<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'index routes']);
        Permission::create(['name' => 'show routes']);
        Permission::create(['name' => 'create routes']);
        Permission::create(['name' => 'edit routes']);
        Permission::create(['name' => 'delete routes']);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $bezoeker = Role::create(['name' => 'bezoeker']);
        $bezoeker->givePermissionTo(['index routes', 'show routes']);

        // Gebruiker - mag bekijken en routes reserveren of feedback geven (optioneel)
        $user = Role::create(['name' => 'user']);
        $user->givePermissionTo(['index routes', 'show routes']);

        // Admin - mag alles
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());
    }
}
