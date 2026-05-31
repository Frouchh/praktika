<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $products = [
            ['Картофель', 'кг'], ['Морковь', 'кг'], ['Лук репчатый', 'кг'],
            ['Капуста белокочанная', 'кг'], ['Свёкла', 'кг'], ['Томаты', 'кг'],
            ['Огурцы', 'кг'], ['Перец болгарский', 'кг'], ['Баклажан', 'кг'],
            ['Кабачок', 'шт'], ['Тыква', 'шт'], ['Чеснок', 'кг'],
            ['Яблоки', 'кг'], ['Груши', 'кг'], ['Виноград', 'кг'],
            ['Апельсины', 'кг'], ['Лимоны', 'кг'], ['Бананы', 'кг'],
            ['Клубника', 'кг'], ['Арбуз', 'шт'], ['Дыня', 'шт'],
            ['Укроп', 'пучок'], ['Петрушка', 'пучок'], ['Кинза', 'пучок'],
            ['Шпинат', 'кг'], ['Редис', 'кг'], ['Брокколи', 'кг'],
        ];

        [$name, $unit] = $this->faker->randomElement($products);
        $slug = Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1, 9999);

        return [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->faker->optional()->sentence(10),
            'price'       => $this->faker->randomFloat(2, 20, 500),
            'unit'        => $unit,
            'stock'       => $this->faker->numberBetween(0, 500),
            'image'       => null,
            'is_active'   => $this->faker->boolean(85),
            'category_id' => Category::factory(),
        ];
    }
}
