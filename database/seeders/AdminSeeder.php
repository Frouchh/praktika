<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@ovoshchebaza.ru'],
            [
                'name'     => 'Администратор',
                'email'    => 'admin@ovoshchebaza.ru',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );
    }
}
