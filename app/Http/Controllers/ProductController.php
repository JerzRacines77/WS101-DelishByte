<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function show(Product $product): Response
    {
        // A hidden product behaves as if it doesn't exist.
        abort_if($product->hidden_at !== null, 404);

        $response = response(
            view('products.show', ['product' => $product])
        );

        // Remember the last product the visitor viewed (30 days).
        $response->cookie(
            'last_viewed_product',
            $product->id,
            60 * 24 * 30,   // minutes
            '/',
            null,
            false,          // secure: set to true in production behind HTTPS
            true,           // httpOnly: not accessible via JS
            false,
            'lax'
        );

        return $response;
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = collect();

        if ($q !== '') {
            // The search text is passed as a bound parameter, so it can't inject SQL.
            // % and _ are escaped so they are searched for literally.
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';

            $products = Product::listed()->where('name', 'like', $like)->orderBy('name')->get();
        }

        return view('products.search', compact('q', 'products'));
    }

    public function category(string $category)
    {
        return view('products.category', [
            'category' => $category,
            'products' => Product::listed()->where('category', $category)->orderByDesc('id')->get(),
        ]);
    }
}
