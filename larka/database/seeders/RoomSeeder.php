<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create(['name' => 'Кинозал Premier', 'type' => 'Кинозал']);
        Room::create(['name' => 'Лаунж-зона', 'type' => 'Коворкинг']);
        Room::create(['name' => 'Конференц-зал А', 'type' => 'Аудитория']);
        Room::create(['name' => 'Переговорная №5', 'type' => 'Аудитория']);
        Room::create(['name' => 'Коворкинг Open Space', 'type' => 'Коворкинг']);
    }
}