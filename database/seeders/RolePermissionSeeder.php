<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage-users',
            'manage-categories',
            'manage-formations',
            'manage-sessions',
            'manage-enrollments',
            'publish-formation',
            'view-dashboard',
            'manage-blog',
            'view-reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $trainer    = Role::firstOrCreate(['name' => 'formateur']);
        $participant = Role::firstOrCreate(['name' => 'participant']);

        $superAdmin->givePermissionTo(Permission::all());

        $admin->givePermissionTo([
            'manage-users', 'manage-categories', 'manage-formations',
            'manage-sessions', 'manage-enrollments', 'publish-formation',
            'view-dashboard', 'manage-blog', 'view-reports',
        ]);

        $trainer->givePermissionTo([
            'view-dashboard', 'manage-sessions',
        ]);

        $participant->givePermissionTo([]);
    }
}
