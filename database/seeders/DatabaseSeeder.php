<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $clientRole = Role::firstOrCreate(['name' => 'user']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Администратор Парка',
                'email' => 'admin@driveflow.ru',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'is_blocked' => false,
            ]
        );

        User::firstOrCreate(
            ['username' => 'manager'],
            [
                'name' => 'Менеджер Алексей',
                'email' => 'manager@driveflow.ru',
                'password' => Hash::make('password123'),
                'role_id' => $managerRole->id,
                'is_blocked' => false,
            ]
        );

        User::firstOrCreate(
            ['username' => 'client'],
            [
                'name' => 'Иван Петров',
                'email' => 'client@driveflow.ru',
                'password' => Hash::make('password123'),
                'role_id' => $clientRole->id,
                'is_blocked' => false,
            ]
        );

        $cars = [
            [
                'brand' => 'Kia',
                'model' => 'Rio X-Line',
                'year' => 2023,
                'category' => 'Эконом',
                'transmission' => 'АКПП',
                'price_per_day' => 2800,
                'image_url' => 'https://unsplash.com',
                'description' => 'Экономичный городской кросс-хэтчбек с подогревом руля, климат-контролем и камерой заднего вида.',
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Camry 3.5',
                'year' => 2024,
                'category' => 'Бизнес',
                'transmission' => 'АКПП',
                'price_per_day' => 6500,
                'image_url' => 'https://unsplash.com',
                'description' => 'Комфортный бизнес-седан с кожаным салоном, адаптивным круиз-контролем и премиальной акустикой.',
            ],
            [
                'brand' => 'BMW',
                'model' => '5 Series M-Sport',
                'year' => 2024,
                'category' => 'Бизнес',
                'transmission' => 'АКПП',
                'price_per_day' => 9800,
                'image_url' => 'https://unsplash.com',
                'description' => 'Динамичный немецкий седан для деловых поездок и особых случаев. Полный привод xDrive.',
            ],
            [
                'brand' => 'Hyundai',
                'model' => 'Tucson',
                'year' => 2023,
                'category' => 'Внедорожник',
                'transmission' => 'АКПП',
                'price_per_day' => 4900,
                'image_url' => 'https://unsplash.com',
                'description' => 'Просторный семейный кроссовер с вместительным багажником и панорамной крышей.',
            ],
            [
                'brand' => 'Skoda',
                'model' => 'Octavia A8',
                'year' => 2023,
                'category' => 'Комфорт',
                'transmission' => 'АКПП',
                'price_per_day' => 3700,
                'image_url' => 'https://unsplash.com',
                'description' => 'Практичный лифтбек с низким расходом топлива и цифровой приборной панелью.',
            ],
            [
                'brand' => 'Volkswagen',
                'model' => 'Polo',
                'year' => 2022,
                'category' => 'Эконом',
                'transmission' => 'МКПП',
                'price_per_day' => 2200,
                'image_url' => 'https://unsplash.com',
                'description' => 'Надёжный и неприхотливый седан на механике для уверенных поездок по городу и трассе.',
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
