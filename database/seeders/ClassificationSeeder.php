<?php

namespace Database\Seeders;

use App\Actions\SaveClassification;
use App\Models\Classification;
use Illuminate\Database\Seeder;

class ClassificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SaveClassification $save): void
    {
        $manual = [
            [
                'name' => 'Electrónica',
                'description' => 'Dispositivos y accesorios electrónicos.',
                'color_badge' => '#0d6efd',
                'is_active' => true,
            ],
            [
                'name' => 'Hogar',
                'description' => 'Artículos para el hogar y la cocina.',
                'color_badge' => '#198754',
                'is_active' => true,
            ],
        ];
        $generated = [];

        for ($i = 0; $i < 50000; $i++) {
            $generated[] = [
                'name' => ucfirst(fake()->unique()->words(3, true)),
                'description' => fake()->sentence(),
                'color_badge' => fake()->hexColor(),
                'is_active' => fake()->boolean(80), // 80% chance of being active
            ];
        }

        foreach (array_merge($manual, $generated) as $item) {
            $save->handle($item, Classification::firstWhere('name', $item['name']));
        }
    }
}
