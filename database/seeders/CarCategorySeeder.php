<?php

namespace Database\Seeders;

use App\Models\CarCategory;
use Illuminate\Database\Seeder;

class CarCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'City Car',
                'description' => 'Mobil kompak dan irit bahan bakar untuk mobilitas di dalam kota.',
                'deposit_amount' => 500000,
            ],
            [
                'name' => 'MPV',
                'description' => 'Mobil keluarga dengan kabin luas untuk perjalanan nyaman bersama.',
                'deposit_amount' => 1000000,
            ],
            [
                'name' => 'SUV',
                'description' => 'Mobil tangguh dengan ground clearance tinggi untuk segala medan.',
                'deposit_amount' => 1500000,
            ],
        ];

        foreach ($categories as $category) {
            CarCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
