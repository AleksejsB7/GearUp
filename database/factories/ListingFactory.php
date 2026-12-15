<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'make' => 'BMW',
            'model' => '320',
            'year' => 2018,
            'price' => 10000,
            'fuel_type' => 'benzīns',
            'mileage' => 100000,
            'vehicle_type' => 'auto',
            'engine_volume' => 2.0,
            'description' => 'Pārdod labu auto.',
            'vin' => null,
            'car_number' => null,
            'phone' => '20000000',
        ];
    }
}
