<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Array data admin
        $arrayAdmin = [
            'name' => 'Egov',
            'email' => 'egov@gmail.com',
            'password' => Hash::make('password'), // Hash password here
        ];

        // Create admin user using factory and assign address
        $admin = User::factory()->create($arrayAdmin);
        $adminAddress = $admin->address()->create([
            'address' => 'Jl. ' . $admin->name,
            'provinsi' => 'Jawa Timur',
            'kota_kabupaten' => 'Surabaya',
            'kecamatan' => 'Kecamatan ' . $admin->name,
            'kelurahan' => 'Kelurahan ' . $admin->name,
            'is_surabaya' => true
        ]);

        // Assign role to admin
        $admin->assignRole('Admin');

        // Optional: Create Super Admin
        // $superAdmin = User::factory()->create([
        //     'name' => 'Super Admin',
        //     'email' => 'superadmin@gmail.com',
        //     'password' => Hash::make('superpassword'), // Example password
        // ]);

        // $superAdmin->assignRole('Super-Admin');
    }
}
