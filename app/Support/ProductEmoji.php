<?php

namespace App\Support;

class ProductEmoji
{
    public static function forName(string $name): string
    {
        $n = mb_strtolower($name);

        return match (true) {
            str_contains($n, 'морков')   => '🥕',
            str_contains($n, 'картоф')   => '🥔',
            str_contains($n, 'томат') || str_contains($n, 'помидор') => '🍅',
            str_contains($n, 'огурц')    => '🥒',
            str_contains($n, 'капуст')   => '🥬',
            str_contains($n, 'яблок')    => '🍎',
            str_contains($n, 'лимон')    => '🍋',
            str_contains($n, 'апельсин') => '🍊',
            str_contains($n, 'банан')    => '🍌',
            str_contains($n, 'виноград') => '🍇',
            str_contains($n, 'клубник')  => '🍓',
            str_contains($n, 'арбуз')    => '🍉',
            str_contains($n, 'дыня')     => '🍈',
            str_contains($n, 'брокол')   => '🥦',
            str_contains($n, 'перец')    => '🫑',
            str_contains($n, 'чеснок')   => '🧄',
            str_contains($n, 'лук')      => '🧅',
            str_contains($n, 'груш')     => '🍐',
            str_contains($n, 'тыкв')     => '🎃',
            str_contains($n, 'свёкл') || str_contains($n, 'свекл') => '🟣',
            str_contains($n, 'редис')    => '🔴',
            str_contains($n, 'баклажан') => '🍆',
            str_contains($n, 'кабач')    => '🥒',
            str_contains($n, 'укроп') || str_contains($n, 'петруш') || str_contains($n, 'кинз') || str_contains($n, 'шпинат') || str_contains($n, 'сельдер') => '🌿',
            str_contains($n, 'имбир')    => '🫚',
            default => '🥗',
        };
    }
}
