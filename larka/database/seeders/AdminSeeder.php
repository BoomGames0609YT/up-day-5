<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'login' => 'Admin26',
            'password' => Hash::make('Demo20'),
            'fio' => 'Администратор',
            'phone' => '000',
            'email' => 'admin@test.ru',
            'is_admin' => true,
        ]);
    }
}