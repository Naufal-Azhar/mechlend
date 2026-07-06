<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipment>
 */
class EquipmentFactory extends Factory
{
    public function definition(): array
    {
        $total = rand(3, 20);

        return [
            'category_id' => rand(1, 4),
            'name' => fake()->randomElement([
                'Arduino Uno R3', 'ESP32 DevKit V4', 'Sensor Ultrasonik HC-SR04',
                'Sensor Suhu DHT22', 'Motor DC 12V', 'Servo MG996R',
                'Relay 4 Channel', 'Multimeter Digital', 'Osiloskop Rigol DS1054Z',
                'STM32 Blue Pill', 'Sensor Cahaya LDR', 'Raspberry Pi 4 Model B',
                'Stepper Motor NEMA17', 'Power Supply DC 30V',
            ]),
            'serial_number' => 'MCL-' . fake()->unique()->numerify('####'),
            'total_stock' => $total,
            'available_stock' => $total,
        ];
    }
}
