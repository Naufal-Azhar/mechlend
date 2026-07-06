<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Mikrokontroler', 'description' => 'Arduino, ESP32, STM32, Raspberry Pi', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sensor', 'description' => 'Ultrasonik, Suhu, Cahaya, Gerak', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Aktuator', 'description' => 'Motor DC, Servo, Stepper, Relay', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Alat Ukur', 'description' => 'Multimeter, Osiloskop, Power Supply', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
