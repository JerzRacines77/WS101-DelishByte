<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public const CATEGORIES = ['main dish', 'side dish', 'drinks', 'desserts'];

    /** Products currently on the menu. */
    public function index()
    {
        return view('admin.products.index', [
            'products'   => Product::listed()->orderByDesc('id')->paginate(12)->withQueryString(),
            'categories' => self::CATEGORIES,
        ]);
    }

    /** Products the admin has hidden. */
    public function hidden()
    {
        return view('admin.products.hidden', [
            'products' => Product::unlisted()->orderByDesc('hidden_at')->paginate(12)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100', 'unique:products,name'],
            'price'    => ['required', 'integer', 'min:1', 'max:1000000'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'image'    => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.unique' => 'product name already exists (it may be in your hidden products)!',
            'image.max'   => 'image size is too large (max 2 MB)!',
        ]);

        Product::create([
            'name'     => $data['name'],
            'price'    => $data['price'],
            'category' => $data['category'],
            'image'    => $this->storeImage($request->file('image')),
        ]);

        return back()->with('messages', ['new product added!']);
    }

    public function edit(Product $product)
    {
        $categories = self::CATEGORIES;

        // If the product has an older, custom category, keep it selectable.
        if (! in_array($product->category, $categories, true)) {
            array_unshift($categories, $product->category);
        }

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100', Rule::unique('products', 'name')->ignore($product->id)],
            'price'    => ['required', 'integer', 'min:1', 'max:1000000'],
            'category' => ['required', 'string', 'max:100'],
            'image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.unique' => 'product name already exists!',
            'image.max'   => 'image size is too large (max 2 MB)!',
        ]);

        $oldImage = $product->image;

        $product->fill([
            'name'     => $data['name'],
            'price'    => $data['price'],
            'category' => $data['category'],
        ]);

        if ($request->hasFile('image')) {
            $product->image = $this->storeImage($request->file('image'));
        }

        $product->save();

        if ($request->hasFile('image')) {
            $this->deleteImage($oldImage);
        }

        return back()->with('messages', ['product updated!']);
    }

    /** Take a product off the menu. Nothing is deleted: the product and its image are kept. */
    public function hide(Product $product)
    {
        DB::transaction(function () use ($product) {
            $product->update(['hidden_at' => now()]);

            // Customers can't check out something that is no longer on the menu.
            Cart::where('pid', $product->id)->delete();
        });

        return back()->with('messages', ['product hidden from the menu!']);
    }

    /** Put a hidden product back on the menu. */
    public function unhide(Product $product)
    {
        $product->update(['hidden_at' => null]);

        return back()->with('messages', ['product is back on the menu!']);
    }

    // ---- Image storage -------------------------------------------------------
    // Images go into public/uploaded_img for now. On Vercel the disk is not
    // permanent, so in step 7 only these two methods change (to cloud storage).

    private function storeImage(UploadedFile $file): string
    {
        $name = Str::random(24) . '.' . $file->extension();
        $file->move(public_path('uploaded_img'), $name);

        return $name;
    }

    private function deleteImage(string $image): void
    {
        // Keep the file if another product still uses it.
        if (Product::where('image', $image)->exists()) {
            return;
        }

        File::delete(public_path('uploaded_img/' . basename($image)));
    }
}
