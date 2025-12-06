<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Booking::create([
            'customer_id' => 2, // Assuming a customer user exists
            'vehicle_id' => 1, // Auto ID
            'vehicle_type' => 'App\\Models\\Auto',
            'pickup_date' => '2025-10-25',
            'pickup_time' => '10:00',
            'dropoff_date' => '2025-10-27',
            'dropoff_time' => '10:00',
            'status' => 'active',
            'total_amount' => 3000.00,
            'additional_driver' => false,
            'notes' => 'Test booking',
        ]);

        \App\Models\Booking::create([
            'customer_id' => 2,
            'vehicle_id' => 2, // SUV ID
            'vehicle_type' => 'App\\Models\\Suv',
            'pickup_date' => '2025-10-26',
            'pickup_time' => '14:00',
            'dropoff_date' => '2025-10-28',
            'dropoff_time' => '14:00',
            'status' => 'active',
            'total_amount' => 4000.00,
            'additional_driver' => true,
            'notes' => 'Another test booking',
        ]);
    }
}
