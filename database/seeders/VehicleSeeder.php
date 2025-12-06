<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Auto::create([
            'user_id' => 1, // Assuming a car owner user exists
            'owner' => 'John Doe',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'class' => 'Sedan',
            'year' => 2020,
            'color' => 'White',
            'seats' => 5,
            'fuel_used' => 'Gasoline',
            'contact_number' => '1234567890',
            'address' => '123 Main St',
            'transmission' => 'Automatic',
            'price' => 1500.00,
            'availability_status' => 'available',
            'vehicle_id' => 'AUTO001',
        ]);

        \App\Models\Suv::create([
            'user_id' => 1,
            'owner' => 'Jane Smith',
            'make' => 'Honda',
            'model' => 'CR-V',
            'class' => 'SUV',
            'year' => 2019,
            'color' => 'Black',
            'seats' => 7,
            'fuel_used' => 'Gasoline',
            'contact_number' => '0987654321',
            'address' => '456 Elm St',
            'transmission' => 'Manual',
            'price' => 2000.00,
            'availability_status' => 'available',
            'vehicle_id' => 'SUV001',
        ]);

        \App\Models\Van::create([
            'user_id' => 1,
            'owner' => 'Bob Johnson',
            'make' => 'Ford',
            'model' => 'Transit',
            'class' => 'Van',
            'year' => 2021,
            'color' => 'Blue',
            'seats' => 12,
            'fuel_used' => 'Diesel',
            'contact_number' => '1122334455',
            'address' => '789 Oak St',
            'transmission' => 'Automatic',
            'price' => 2500.00,
            'availability_status' => 'available',
            'vehicle_id' => 'VAN001',
        ]);
    }
}
