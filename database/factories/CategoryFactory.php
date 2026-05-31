<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $names = [
            'Овощи', 'Фрукты', 'Зелень', 'Бахчевые',
            'Корнеплоды', 'Капустные', 'Цитрусовые', 'Ягоды',
        ];

        $name = $this->faker->unique()->randomElement($names);

        return [
            'name' => $name,
            'slug' => Str::slug($name . '-' . $this->faker->unique()->numberBetween(1, 999)),
        ];
    }
}
