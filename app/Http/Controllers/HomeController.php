<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'newArrivals' => Product::whereNull('sale_price')->where('is_featured', false)->latest('id')->take(4)->get(),
            'featured' => Product::where('is_featured', true)->first(),
            'onSale' => Product::onSale()->take(4)->get(),
        ]);
    }
}
