<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Buat permission
        $permissions = [
            'create articles',
            'edit articles',
            'delete articles',
            'view articles',
            'manage users',
            'manage categories',
        ];

        foreach ($permissions as $permission) {
    Permission::firstOrCreate(['name' => $permission]);
}


        // Buat role
        $adminRole  = Role::firstOrCreate(['name' => 'admin']);
        $writerRole = Role::firstOrCreate(['name' => 'writer']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);


        // Tetapkan permission ke role
        $adminRole->givePermissionTo(Permission::all());

        $writerRole->givePermissionTo([
            'create articles',
            'edit articles',
            'view articles',
        ]);

        $editorRole->givePermissionTo([
            'edit articles',
            'manage categories',
            'view articles',
        ]);

        // Tetapkan role ke user admin (email: admin@example.com)
        $admin = User::where('email', 'admin@example.com')->first();

        if ($admin) {
            $admin->assignRole('admin');
        }
    }
}
