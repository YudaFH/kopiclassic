<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $drinks = [
            [
                'id' => 1,
                'name' => 'Kopi Susu Gula Aren',
                'description' => 'Signature iced coffee dengan gula aren.',
                'base_price' => 22000,
                'tag' => 'Signature',
            ],
            [
                'id' => 2,
                'name' => 'Es Kopi Latte',
                'description' => 'Kopi susu klasik dengan espresso shot.',
                'base_price' => 25000,
                'tag' => 'Classic',
            ],
            [
                'id' => 3,
                'name' => 'Matcha Latte',
                'description' => 'Matcha Jepang dengan susu segar.',
                'base_price' => 26000,
                'tag' => 'Non-coffee',
            ],
            [
                'id' => 4,
                'name' => 'Chocolate Hazelnut',
                'description' => 'Cokelat creamy dengan hazelnut.',
                'base_price' => 27000,
                'tag' => 'Rich',
            ],
        ];

        $sizes = [
            ['id' => 'r', 'label' => 'Regular', 'extra_price' => 0],
            ['id' => 'l', 'label' => 'Large', 'extra_price' => 3000],
        ];

        $sugarLevels = [
            'normal' => 'Normal',
            'less'   => 'Less Sugar',
            'no'     => 'No Sugar',
        ];

        $iceLevels = [
            'normal' => 'Normal Ice',
            'less'   => 'Less Ice',
            'no'     => 'No Ice',
        ];

        $toppings = [
            ['id' => 'boba', 'label' => 'Boba', 'price' => 5000],
            ['id' => 'grass_jelly', 'label' => 'Cincau', 'price' => 4000],
            ['id' => 'pudding', 'label' => 'Pudding', 'price' => 5000],
        ];

        return view('order.index', compact(
            'drinks',
            'sizes',
            'sugarLevels',
            'iceLevels',
            'toppings'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'drink_id'      => 'required',
            'size'          => 'required',
            'sugar'         => 'required',
            'ice'           => 'required',
            'qty'           => 'required|integer|min:1',
            'toppings'      => 'array',
            'customer_name' => 'nullable|string|max:100',
            'notes'         => 'nullable|string|max:255',
        ]);

        // TODO: simpan ke DB / keranjang beneran
        return back()->with('success', 'Pesanan kopi kamu sudah ditambahkan (dummy).');
    }
}