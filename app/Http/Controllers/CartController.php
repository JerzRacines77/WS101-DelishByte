<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->cartItems()->get();
        $products = Product::query()
            ->whereIn('id', $items->pluck('pid')->unique())
            ->get()
            ->keyBy('id');

        $staleIds = [];

        foreach ($items as $item) {
            $product = $products->get($item->pid);

            if (! $product || $product->hidden_at !== null) {
                $staleIds[] = $item->id;
                continue;
            }

            $item->forceFill([
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
            ])->save();
        }

        if ($staleIds !== []) {
            $request->user()->cartItems()->whereIn('id', $staleIds)->delete();
            $items = $items->reject(fn ($item) => in_array($item->id, $staleIds, true));
        }

        $total = $items->sum(fn ($item) => $item->price * $item->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'pid' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = $data['qty'] ?? 1;
        $user = $request->user();

        $result = DB::transaction(function () use ($request, $user, $data, $quantity) {
            $product = Product::lockForUpdate()->findOrFail($data['pid']);

            if ($product->hidden_at !== null) {
                return ['error' => true, 'message' => 'sorry, this product is no longer available.', 'status' => 409];
            }

            $item = $user->cartItems()->where('pid', $product->id)->lockForUpdate()->first();
            $snapshot = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
            ];

            if ($item) {
                $item->update(array_merge($snapshot, ['quantity' => $quantity]));
                return ['error' => false, 'message' => 'Item quantity updated', 'updated' => true, 'quantity' => $quantity];
            }

            $user->cartItems()->create(array_merge($snapshot, [
                'pid' => $product->id,
                'quantity' => $quantity,
            ]));

            return ['error' => false, 'message' => 'Item added to cart', 'updated' => false, 'quantity' => $quantity];
        });

        $result['cart_count'] = $user->cartItems()->count();
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($result, $result['status'] ?? 200);
        }

        return back()->with('messages', [$result['message']]);
    }

    public function update(Request $request, int $cart)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $result = DB::transaction(function () use ($request, $cart, $data) {
            // Lock the row and scope it to the logged-in user.
            $item = $request->user()->cartItems()->whereKey($cart)->lockForUpdate()->firstOrFail();
            $product = Product::lockForUpdate()->find($item->pid);

            if (! $product || $product->hidden_at !== null) {
                $item->delete();

                return [
                    'error' => true,
                    'message' => 'This product is no longer available and was removed from your cart.',
                    'cart_total' => $request->user()->cartItems()->get()->sum(fn ($row) => $row->price * $row->quantity),
                ];
            }

            $snapshot = [
                'quantity' => $data['qty'],
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
            ];

            $item->update($snapshot);

            return [
                'error' => false,
                'message' => 'Item quantity updated',
                'quantity' => $data['qty'],
                'line_total' => $product->price * $data['qty'],
                'cart_total' => $request->user()->cartItems()->get()->sum(fn ($row) => $row->price * $row->quantity),
            ];
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($result, $result['error'] ? 409 : 200);
        }

        return back()->with('messages', [$result['message']]);
    }

    public function destroy(Request $request, int $cart)
    {
        $request->user()->cartItems()->findOrFail($cart)->delete();

        return back()->with('messages', ['cart item deleted!']);
    }

    public function clear(Request $request)
    {
        $request->user()->cartItems()->delete();

        return back()->with('messages', ['deleted all from cart!']);
    }
}
