<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarCategory;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cityCar = CarCategory::where('name', 'City Car')->firstOrFail();
        $mpv = CarCategory::where('name', 'MPV')->firstOrFail();
        $suv = CarCategory::where('name', 'SUV')->firstOrFail();

        $cars = [
            // City Car (3 unit - Rp300.000/hari)
            [
                'category_id' => $cityCar->id,
                'brand' => 'Toyota',
                'model' => 'Agya',
                'plate_number' => 'B 1001 SRL',
                'year' => 2023,
                'seats' => 5,
                'transmission' => 'matic',
                'fuel_type' => 'gasoline',
                'price_per_day' => 300000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],
            [
                'category_id' => $cityCar->id,
                'brand' => 'Honda',
                'model' => 'Brio',
                'plate_number' => 'B 1002 SRL',
                'year' => 2024,
                'seats' => 5,
                'transmission' => 'matic',
                'fuel_type' => 'gasoline',
                'price_per_day' => 300000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],
            [
                'category_id' => $cityCar->id,
                'brand' => 'Daihatsu',
                'model' => 'Ayla',
                'plate_number' => 'B 1003 SRL',
                'year' => 2022,
                'seats' => 5,
                'transmission' => 'manual',
                'fuel_type' => 'gasoline',
                'price_per_day' => 300000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],

            // MPV (3 unit - Rp450.000/hari)
            [
                'category_id' => $mpv->id,
                'brand' => 'Toyota',
                'model' => 'Avanza',
                'plate_number' => 'B 2001 SRL',
                'year' => 2023,
                'seats' => 7,
                'transmission' => 'matic',
                'fuel_type' => 'gasoline',
                'price_per_day' => 450000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],
            [
                'category_id' => $mpv->id,
                'brand' => 'Mitsubishi',
                'model' => 'Xpander',
                'plate_number' => 'B 2002 SRL',
                'year' => 2024,
                'seats' => 7,
                'transmission' => 'matic',
                'fuel_type' => 'gasoline',
                'price_per_day' => 450000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],
            [
                'category_id' => $mpv->id,
                'brand' => 'Daihatsu',
                'model' => 'Xenia',
                'plate_number' => 'B 2003 SRL',
                'year' => 2022,
                'seats' => 7,
                'transmission' => 'manual',
                'fuel_type' => 'gasoline',
                'price_per_day' => 450000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],

            // SUV (2 unit - Rp650.000/hari)
            [
                'category_id' => $suv->id,
                'brand' => 'Toyota',
                'model' => 'Fortuner',
                'plate_number' => 'B 3001 SRL',
                'year' => 2023,
                'seats' => 7,
                'transmission' => 'matic',
                'fuel_type' => 'diesel',
                'price_per_day' => 650000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],
            [
                'category_id' => $suv->id,
                'brand' => 'Honda',
                'model' => 'CR-V',
                'plate_number' => 'B 3002 SRL',
                'year' => 2024,
                'seats' => 7,
                'transmission' => 'matic',
                'fuel_type' => 'hybrid',
                'price_per_day' => 650000,
                'driver_fee_per_day' => 150000,
                'status' => 'available',
            ],
        ];

        foreach ($cars as $car) {
            Car::updateOrCreate(
                ['plate_number' => $car['plate_number']],
                $car
            );
        }
    }
}
