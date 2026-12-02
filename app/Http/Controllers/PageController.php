<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(Request $request)
    {
        // Read the last-viewed product cookie set in ProductController::show().
        $lastViewedProductId = $request->cookie('last_viewed_product');

        $lastViewedProduct = $lastViewedProductId
            ? Product::listed()->find((int) $lastViewedProductId)
            : null;

        return view('pages.home', [
            'products'           => Product::listed()->orderByDesc('id')->limit(6)->get(),
            'lastViewedProduct'  => $lastViewedProduct,
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function menu()
    {
        return view('pages.menu', [
            'products' => Product::listed()->orderByDesc('id')->get(),
        ]);
    }
}
