<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'customer@ovoshchebaza.ru'],
            [
                'name'     => 'Иван Покупатель',
                'email'    => 'customer@ovoshchebaza.ru',
                'phone'    => '+7 (900) 123-45-67',
                'password' => Hash::make('customer123'),
                'is_admin' => false,
            ]
        );
    }
}
