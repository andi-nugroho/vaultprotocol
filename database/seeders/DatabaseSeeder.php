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
        User::updateOrCreate(['email' => 'admin@rentkos.com'], [
            'name' => 'Super Admin',
            'phone' => '081111111111',
            'password' => bcrypt('password'),
            'role' => 'ADMIN',
        ]);

        User::updateOrCreate(['email' => 'tenant@rentkos.com'], [
            'name' => 'Budi Tenant',
            'phone' => '082222222222',
            'password' => bcrypt('password'),
            'role' => 'TENANT',
        ]);
    }
}
