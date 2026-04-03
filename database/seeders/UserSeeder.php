<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@formation.com'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password'),
                'phone'    => '+212600000001',
                'locale'   => 'fr',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super-admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@formation.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password'),
                'phone'    => '+212600000002',
                'locale'   => 'fr',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        $trainer = User::firstOrCreate(
            ['email' => 'trainer@formation.com'],
            [
                'name'     => 'Mohammed Alami',
                'password' => Hash::make('password'),
                'phone'    => '+212600000003',
                'locale'   => 'fr',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $trainer->assignRole('formateur');

        User::factory(10)->create()->each(fn($u) => $u->assignRole('participant'));
    }
}
