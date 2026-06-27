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
        $admin = User::updateOrCreate(['email' => 'admin@rentkos.com'], [
            'name' => 'Super Admin',
            'phone' => '081111111111',
            'password' => bcrypt('password'),
            'role' => 'ADMIN',
        ]);

        $tenant = User::updateOrCreate(['email' => 'tenant@rentkos.com'], [
            'name' => 'Budi Tenant',
            'phone' => '082222222222',
            'password' => bcrypt('password'),
            'role' => 'TENANT',
        ]);

        $branch = \App\Models\Branch::firstOrCreate(['name' => 'Kos Utama'], [
            'address' => 'Jl. Merdeka No 1',
            'manager_name' => 'Pak Budi',
            'phone' => '081234567890',
        ]);

        \App\Models\Room::firstOrCreate(['room_number' => 'A01'], [
            'branch_id' => $branch->id,
            'floor' => 1,
            'type' => 'STANDARD',
            'price_per_month' => 1500000,
            'status' => 'AVAILABLE',
        ]);
        
        \App\Models\Room::firstOrCreate(['room_number' => 'K201'], [
            'branch_id' => $branch->id,
            'floor' => 2,
            'type' => 'DELUXE',
            'price_per_month' => 2000000,
            'status' => 'AVAILABLE',
        ]);
    }
}
