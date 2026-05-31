<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Овощи',       'slug' => 'ovoshhi',     'description' => 'Свежие овощи с местных полей'],
            ['name' => 'Фрукты',      'slug' => 'frukty',      'description' => 'Сезонные и импортные фрукты'],
            ['name' => 'Зелень',      'slug' => 'zelen',       'description' => 'Ароматная зелень и салаты'],
            ['name' => 'Бахчевые',    'slug' => 'bakhchevye',  'description' => 'Арбузы, дыни и тыквы'],
            ['name' => 'Корнеплоды',  'slug' => 'korneplody',  'description' => 'Свёкла, редис, имбирь'],
            ['name' => 'Ягоды',       'slug' => 'yagody',      'description' => 'Свежие ягоды в сезон'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
