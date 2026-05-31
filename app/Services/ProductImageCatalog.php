<?php

namespace App\Services;

use App\Models\Product;

/**
 * Проверенные файлы Wikimedia Commons (продукты на светлом фоне).
 *
 * @return list<string> URL для скачивания
 */
class ProductImageCatalog
{
    /** @var array<string, list<string>> */
    private const FILES = [
        'картоф' => ['Potatoes.jpg', 'Patates.jpg'],
        'морков' => ['Carrots.jpg', 'CarrotRoots.jpg', 'Carrots_of_many_colors.jpg'],
        'лук' => ['Yellow_Onions.jpg', 'Onions-589x-400.jpg', 'Onions.jpg'],
        'капуст' => ['Cabbage.jpg', 'White_cabbage.jpg', 'Kohlrabi.jpg'],
        'свёкл' => ['Beetroot.jpg', 'Beetroots.jpg', 'Beta_vulgaris_subsp._vulgaris_Root_Beetroot.jpg'],
        'свекл' => ['Beetroot.jpg', 'Beetroots.jpg', 'Beta_vulgaris_subsp._vulgaris_Root_Beetroot.jpg'],
        'редис' => ['Radish_1.jpg', 'Radishes.jpg'],
        'томат' => ['Tomatoes.jpg', 'Tomato_je.jpg'],
        'помидор' => ['Tomatoes.jpg', 'Tomato_je.jpg'],
        'огурц' => ['English_cucumbers.jpg', 'Cucumbers.jpg', 'Cucumber_fruit_(PSF).png'],
        'перец болгар' => ['Red_Bell_Pepper.jpg', 'Bell_pepper.jpg', 'Red_yellow_and_green_peppers.jpg'],
        'баклажан' => ['Eggplant.jpg', 'Aubergine.jpg'],
        'кабач' => ['Courgette.jpg', 'Zucchini.jpg'],
        'арбуз' => ['Watermelon.jpg', 'Watermelon_display.jpg'],
        'дын' => ['Cantaloupe.jpg', 'Melon.jpg'],
        'тыкв' => ['Pumpkins.jpg', 'Pumpkin.jpg'],
        'яблок' => ['Apples.jpg', 'Red_Apples.jpg'],
        'груш' => ['Pears.jpg', 'Pear.jpg'],
        'виноград' => ['Grapes.jpg', 'Grape_clusters.jpg'],
        'апельсин' => ['Oranges.jpg', 'Orange_fruit.jpg'],
        'лимон' => ['Lemons.jpg', 'Lemon.jpg'],
        'банан' => ['Bananas.jpg', 'Banana-Single.jpg'],
        'клубник' => ['Strawberries.jpg', 'Fragaria_vesca_2.jpg'],
        'укроп' => ['Dill_(Anethum_graveolens).jpg', 'Dill_plant.jpg'],
        'петруш' => ['Parsley.jpg', 'Petroselinum_crispum_001.jpg'],
        'кинз' => ['Coriander.jpg', 'Coriandrum_sativum.jpg'],
        'шпинат' => ['Spinach.jpg', 'Spinacia_oleracea_Spinazie_bloeiend.jpg'],
        'брокколи' => ['Broccoli.jpg', 'Broccoli_in_a_market.jpg'],
        'чеснок' => ['Garlic.jpg', 'Allium_sativum_-_Garlic_-_Köhler–s_Medizinal-Pflanzen-001.jpg'],
        'имбир' => ['Ginger_root.jpg', 'Fresh_ginger_rhizome.jpg', 'Ingwer_2_fcm.jpg'],
        'сельдер' => ['Celery.jpg', 'Apium_graveolens_1.jpg'],
        'перец остр' => ['Red_chili_peppers.jpg', 'Habanero.jpg', 'Capsicum_annuum_fruits.jpg'],
    ];

    public function urlsFor(Product $product, ?WikimediaImageResolver $resolver = null): array
    {
        $urls = [];
        $files = $this->filesFor($product);

        if ($resolver) {
            $keyword = $this->searchKeyword($product);
            $files = array_values(array_unique(array_merge(
                $files,
                $resolver->searchFilenames($keyword, 4)
            )));
        }

        foreach ($files as $file) {
            if ($resolver) {
                $direct = $resolver->directUrl($file);
                if ($direct) {
                    $urls[] = $direct;
                }
            }

            $encoded = rawurlencode($file);
            $urls[] = "https://commons.wikimedia.org/wiki/Special:FilePath/{$encoded}?width=800";
        }

        return array_values(array_unique($urls));
    }

    private function searchKeyword(Product $product): string
    {
        $name = mb_strtolower($product->name);

        $map = [
            'картоф' => 'potato',
            'морков' => 'carrot',
            'лук' => 'onion',
            'капуст' => 'cabbage',
            'свёкл' => 'beetroot',
            'свекл' => 'beetroot',
            'редис' => 'radish',
            'томат' => 'tomato',
            'огурц' => 'cucumber',
            'перец болгар' => 'bell pepper',
            'баклажан' => 'eggplant',
            'кабач' => 'zucchini',
            'арбуз' => 'watermelon',
            'дын' => 'melon',
            'тыкв' => 'pumpkin',
            'яблок' => 'apple fruit',
            'груш' => 'pear fruit',
            'виноград' => 'grape',
            'апельсин' => 'orange fruit',
            'лимон' => 'lemon',
            'банан' => 'banana',
            'клубник' => 'strawberry',
            'укроп' => 'dill herb',
            'петруш' => 'parsley',
            'кинз' => 'coriander',
            'шпинат' => 'spinach',
            'брокколи' => 'broccoli',
            'чеснок' => 'garlic',
            'имбир' => 'ginger root',
            'сельдер' => 'celery',
            'перец остр' => 'chili pepper',
        ];

        foreach ($map as $needle => $keyword) {
            if (str_contains($name, $needle)) {
                return $keyword;
            }
        }

        return 'vegetable food';
    }

    /** @return list<string> */
    public function filesFor(Product $product): array
    {
        $name = mb_strtolower($product->name);

        foreach (self::FILES as $needle => $files) {
            if (str_contains($name, $needle)) {
                return $files;
            }
        }

        return ['Vegetables_market.jpg', 'Fresh_vegetables.jpg'];
    }
}
