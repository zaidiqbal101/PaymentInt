<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = $this->products();

        return view('products.index', compact('products'));
    }

    // helper method
    public function products()
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'Basic Plan',
                'price' => 120,
                'description' => 'Best for beginners'
            ],
            2 => [
                'id' => 2,
                'name' => 'Standard Plan',
                'price' => 270,
                'description' => 'For small teams'
            ],
            3 => [
                'id' => 3,
                'name' => 'Pro Plan',
                'price' => 5400,
                'description' => 'For businesses'
            ],
            4 => [
                'id' => 4,
                'name' => 'Enterprise Plan',
                'price' => 15000,
                'description' => 'Large scale usage'
            ],
        ];
    }

    public function show($id)
    {
        $products = $this->products();

        abort_if(!isset($products[$id]), 404);

        return view('payment.pay', [
            'product' => $products[$id]
        ]);
    }
}
