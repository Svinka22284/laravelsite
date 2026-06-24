<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Farm;
use App\Models\Field;
use App\Models\Crop;
use App\Models\Machinery;
use App\Models\Operation;
use App\Models\Inventory;

class MainSeeder extends Seeder
{
    public function run(): void
    {
        // FARM
        $farm = Farm::create([
            'name' => 'Огієнко-Новікова',
            'region' => 'Фастівський район',
            'area' => 250,
        ]);

        // FIELDS (под твою миграцию fields)
        $fields = collect([100, 70, 80])->map(function ($area) use ($farm) {
            return Field::create([
                'farm_id' => $farm->id,
                'name' => 'Поле ' . $area,
                'area' => $area,
                'soil_type' => 'Чорнозем типовий',
                'soil_quality' => 3,
                'distance_from_farm' => 1.0,
            ]);
        });

        // CROPS (без user_id + правильные поля)
        $wheat = Crop::create([
            'name' => 'Озима пшениця',
            'variety' => 'Богдана',
            'seeding_rate' => 200,
            'vegetation_days' => 288,
        ]);

        Crop::create([
            'name' => 'Горох',
            'variety' => 'Оплот',
            'seeding_rate' => 250,
            'vegetation_days' => 80,
        ]);

        Crop::create([
            'name' => 'Соняшник',
            'variety' => 'Бельведер',
            'seeding_rate' => 3,
            'vegetation_days' => 108,
        ]);

        // MACHINERY (убрал user_id + добавил model)
        $tractor = Machinery::create([
            'name' => 'John Deere 6125R',
            'model' => '6125R',
            'year' => 2014,
            'fuel_consumption' => 28.8,
            'working_hours' => 280,
        ]);

        // INVENTORY (убрал user_id)
        Inventory::create([
            'name' => 'Дизельне паливо',
            'type' => 'паливо',
            'unit' => 'л',
            'quantity' => 10000,
            'price' => 50,
        ]);

        // OPERATIONS (оставил как есть, структура совпадает)
        foreach ($fields as $field) {
            Operation::create([
                'field_id' => $field->id,
                'operation_type' => 'Оранка',
                'date' => now(),
                'machinery_id' => $tractor->id,
                'fuel_used' => 20,
                'worker' => '1 тракторист',
                'cost' => 500,
                'comment' => 'Глибина 20-25 см',
            ]);
        }
    }
}