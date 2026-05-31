<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use Illuminate\Database\Seeder;

class OrderStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['code' => 'pending', 'name' => 'Новый'],
            ['code' => 'processing', 'name' => 'В обработке'],
            ['code' => 'shipped', 'name' => 'Отправлен'],
            ['code' => 'delivered', 'name' => 'Доставлен'],
            ['code' => 'cancelled', 'name' => 'Отменён'],
        ];

        foreach ($statuses as $status) {
            OrderStatus::firstOrCreate(['code' => $status['code']], $status);
        }
    }
}
