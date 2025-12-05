<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDrinks = [
            [
                'name' => 'Kopi Susu Gula Aren',
                'price' => 22000,
                'tags'  => ['Signature', 'Best Seller'],
                'image_url' => 'https://source.unsplash.com/400x500/?coffee,gula-aren',
            ],
            [
                'name' => 'Es Kopi Latte',
                'price' => 25000,
                'tags'  => ['Classic'],
                'image_url' => 'https://source.unsplash.com/400x500/?ice-latte,coffee',
            ],
            [
                'name' => 'Matcha Latte',
                'price' => 26000,
                'tags'  => ['Non-coffee'],
                'image_url' => 'https://source.unsplash.com/400x500/?matcha-latte',
            ],
        ];

        return view('home', compact('featuredDrinks'));
    }

    public function menu()
    {
        $categories = [
            'signature' => [
                'label' => 'Signature',
                'items' => [
                    [
                        'id' => 1,
                        'name' => 'Kopi Susu Gula Aren',
                        'description' => 'Kopi susu dengan gula aren khas, manis seimbang.',
                        'price' => 22000,
                        'tag' => 'Best Seller',
                        'image_url' => 'https://source.unsplash.com/400x500/?coffee,latte-art',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Kopi Susu Pandan',
                        'description' => 'Kopi susu aromatik dengan sirup pandan lembut.',
                        'price' => 23000,
                        'tag' => 'Signature',
                        'image_url' => 'https://source.unsplash.com/400x500/?iced-coffee,green',
                    ],
                    [
                        'id' => 3,
                        'name' => 'Kopi Susu Caramel',
                        'description' => 'Perpaduan kopi susu dengan caramel yang creamy.',
                        'price' => 24000,
                        'tag' => 'Sweet',
                        'image_url' => 'https://source.unsplash.com/400x500/?caramel-latte',
                    ],
                    [
                        'id' => 4,
                        'name' => 'Kopi Susu Rum Regal (non-alkohol)',
                        'description' => 'Kopi susu dengan biskuit regal dan aroma rum non-alkohol.',
                        'price' => 26000,
                        'tag' => 'Premium',
                        'image_url' => 'https://source.unsplash.com/400x500/?biscuit-coffee',
                    ],
                ],
            ],
            'coffee' => [
                'label' => 'Coffee',
                'items' => [
                    [
                        'id' => 5,
                        'name' => 'Es Kopi Latte',
                        'description' => 'Espresso + susu, rasa klasik yang aman setiap hari.',
                        'price' => 25000,
                        'tag' => 'Classic',
                        'image_url' => 'https://source.unsplash.com/400x500/?iced-latte',
                    ],
                    [
                        'id' => 6,
                        'name' => 'Cappuccino',
                        'description' => 'Espresso, susu, dan foam seimbang, cocok untuk semua waktu.',
                        'price' => 27000,
                        'tag' => 'Hot',
                        'image_url' => 'https://source.unsplash.com/400x500/?cappuccino',
                    ],
                    [
                        'id' => 7,
                        'name' => 'Americano',
                        'description' => 'Espresso dengan air, rasa kopi yang bold dan bersih.',
                        'price' => 20000,
                        'tag' => 'Black',
                        'image_url' => 'https://source.unsplash.com/400x500/?black-coffee',
                    ],
                    [
                        'id' => 8,
                        'name' => 'Café Mocha',
                        'description' => 'Kopi dengan cokelat, pas buat yang suka manis tapi tetap mau kopi.',
                        'price' => 28000,
                        'tag' => 'Chocolate',
                        'image_url' => 'https://source.unsplash.com/400x500/?mocha-coffee',
                    ],
                ],
            ],
            'non_coffee' => [
                'label' => 'Non-coffee',
                'items' => [
                    [
                        'id' => 9,
                        'name' => 'Matcha Latte',
                        'description' => 'Matcha Jepang dengan susu, creamy dan earthy.',
                        'price' => 26000,
                        'tag' => 'Favorite',
                        'image_url' => 'https://source.unsplash.com/400x500/?matcha,tea-latte',
                    ],
                    [
                        'id' => 10,
                        'name' => 'Chocolate Hazelnut',
                        'description' => 'Cokelat pekat dengan aroma hazelnut.',
                        'price' => 27000,
                        'tag' => 'Rich',
                        'image_url' => 'https://source.unsplash.com/400x500/?hot-chocolate',
                    ],
                    [
                        'id' => 11,
                        'name' => 'Red Velvet Latte',
                        'description' => 'Minuman dessert-style dengan rasa red velvet lembut.',
                        'price' => 27000,
                        'tag' => 'Dessert',
                        'image_url' => 'https://source.unsplash.com/400x500/?red-velvet-drink',
                    ],
                    [
                        'id' => 12,
                        'name' => 'Taro Latte',
                        'description' => 'Minuman taro ungu lembut, cocok buat non-kopi lovers.',
                        'price' => 26000,
                        'tag' => 'Non-coffee',
                        'image_url' => 'https://source.unsplash.com/400x500/?purple-milk-tea',
                    ],
                ],
            ],
            'tea' => [
                'label' => 'Tea & Others',
                'items' => [
                    [
                        'id' => 13,
                        'name' => 'Lemon Tea',
                        'description' => 'Teh dengan lemon segar, cocok buat siang hari.',
                        'price' => 18000,
                        'tag' => 'Refreshing',
                        'image_url' => 'https://source.unsplash.com/400x500/?lemon-tea',
                    ],
                    [
                        'id' => 14,
                        'name' => 'Lychee Tea',
                        'description' => 'Teh manis dengan aroma leci.',
                        'price' => 19000,
                        'tag' => 'Light',
                        'image_url' => 'https://source.unsplash.com/400x500/?lychee-tea',
                    ],
                    [
                        'id' => 15,
                        'name' => 'Jasmine Tea Latte',
                        'description' => 'Teh melati dengan susu, wangi dan lembut.',
                        'price' => 21000,
                        'tag' => 'Hot',
                        'image_url' => 'https://source.unsplash.com/400x500/?jasmine-tea',
                    ],
                    [
                        'id' => 16,
                        'name' => 'Peach Tea',
                        'description' => 'Teh buah peach yang segar dan ringan.',
                        'price' => 19000,
                        'tag' => 'Fruity',
                        'image_url' => 'https://source.unsplash.com/400x500/?peach-ice-tea',
                    ],
                ],
            ],
        ];

        return view('menu', compact('categories'));
    }
}
