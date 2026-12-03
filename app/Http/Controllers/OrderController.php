<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private const METHODS = ['cash on delivery', 'credit card'];

    public function checkout(Request $request)
    {
        $user = $request->user();

        try {
            $checkout = DB::transaction(function () use ($user) {
                $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
                $items = $lockedUser->cartItems()->lockForUpdate()->get();

                if ($items->isEmpty()) {
                    return ['error' => 'empty_cart', 'user' => $lockedUser];
                }

                $products = Product::query()
                    ->whereIn('id', $items->pluck('pid')->unique())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $product = $products->get($item->pid);

                    if (! $product || $product->hidden_at !== null) {
                        return [
                            'error' => 'unavailable_product',
                            'user' => $lockedUser,
                            'name' => $product?->name ?? $item->name,
                        ];
                    }

                    $item->name = $product->name;
                    $item->price = $product->price;
                    $item->image = $product->image;
                }

                $total = $items->sum(fn ($item) => $item->price * $item->quantity);

                return ['error' => null, 'user' => $lockedUser, 'items' => $items, 'total' => $total];
            });
        } catch (QueryException $e) {
            Log::error('Checkout page failed to load: ' . $e->getMessage());

            return redirect()->route('cart')
                ->with('messages', ['We could not load your checkout right now. Please try again.']);
        }

        if ($checkout['error'] === 'empty_cart') {
            return redirect()->route('cart')->with('messages', ['your cart is empty']);
        }

        if ($checkout['error'] === 'unavailable_product') {
            return redirect()->route('cart')->with('messages', [($checkout['name'] ?? 'a product') . ' is no longer available.']);
        }

        $user = $checkout['user'];
        $items = $checkout['items'];
        $total = $checkout['total'];

        return view('checkout.index', compact('user', 'items', 'total'));
    }

    public function place(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'method' => ['required', Rule::in(self::METHODS)],
        ], [
            'method.required' => 'please select a payment method!',
            'method.in'       => 'please select a valid payment method!',
        ]);

        try {
            $result = DB::transaction(function () use ($user, $data) {
                // Lock the customer, cart, and products so another request cannot change
                // the checkout while the order is being created or the cart is cleared.
                $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
                $items = $lockedUser->cartItems()->lockForUpdate()->get();

                if ($items->isEmpty()) {
                    return ['error' => 'empty_cart'];
                }

                if (blank($lockedUser->address) || blank($lockedUser->number)) {
                    $missingDetails = [];

                    if (blank($lockedUser->address)) {
                        $missingDetails[] = 'shipping address';
                    }

                    if (blank($lockedUser->number)) {
                        $missingDetails[] = 'phone number';
                    }

                    return [
                        'error' => 'missing_shipping_details',
                        'message' => 'Please update your '.implode(' and ', $missingDetails).' before checking out.',
                    ];
                }

                $products = Product::query()
                    ->whereIn('id', $items->pluck('pid')->unique())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $product = $products->get($item->pid);

                    if (! $product || $product->hidden_at !== null) {
                        return ['error' => 'unavailable_product', 'name' => $product?->name ?? $item->name];
                    }
                }

                foreach ($items as $item) {
                    $product = $products->get($item->pid);

                    // Keep historical order details consistent with the current products.
                    $item->forceFill([
                        'name' => $product->name,
                        'price' => $product->price,
                        'image' => $product->image,
                    ])->save();
                }

                $totalProducts = $items
                    ->map(fn ($item) => "{$item->name} ({$item->price} x {$item->quantity})")
                    ->implode(' - ');
                $totalPrice = $items->sum(fn ($item) => $item->price * $item->quantity);

                $order = Order::create([
                    'user_id'        => $lockedUser->id,
                    'name'           => $lockedUser->name,
                    'number'         => $lockedUser->number,
                    'email'          => $lockedUser->email,
                    'method'         => $data['method'],
                    'address'        => $lockedUser->address,
                    'total_products' => $totalProducts,
                    'total_price'    => $totalPrice,
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item->pid,
                        'name'       => $item->name,
                        'price'      => $item->price,
                        'quantity'   => $item->quantity,
                        'image'      => $item->image,
                    ]);
                }

                $lockedUser->cartItems()->delete();

                return ['error' => null, 'total' => $totalPrice];
            });
        } catch (QueryException $e) {
            Log::error('Order placement failed for user ' . $user->id . ': ' . $e->getMessage());

            return redirect()->route('cart')
                ->with('messages', ['We could not process your order right now. Please try again.']);
        }

        if ($result['error'] === 'empty_cart') {
            return redirect()->route('cart')->with('messages', ['your cart is empty']);
        }

        if ($result['error'] === 'missing_shipping_details') {
            return redirect()->route('checkout')->with('messages', [$result['message']]);
        }

        if ($result['error'] === 'unavailable_product') {
            return redirect()->route('cart')->with('messages', [($result['name'] ?? 'a product') . ' is no longer available.']);
        }

        return redirect()->route('orders')->with('messages', ['order placed successfully!']);
    }

    /** Active orders: anything that is not completed or cancelled yet. */
    public function index(Request $request)
    {
        try {
            $orders = $request->user()->orders()
                ->with('items')
                ->whereNotIn('payment_status', ['completed', 'cancelled'])
                ->orderByDesc('id')
                ->paginate(12)
                ->withQueryString();

            return view('orders.index', ['orders' => $orders]);
        } catch (QueryException $e) {
            Log::error('Failed to load active orders for user ' . $request->user()->id . ': ' . $e->getMessage());

            return redirect()->route('home')
                ->with('messages', ['We could not load your orders right now. Please try again.']);
        }
    }

    /** History: orders that are completed or cancelled. They leave the Orders page automatically. */
    public function history(Request $request)
    {
        try {
            $orders = $request->user()->orders()
                ->with('items')
                ->whereIn('payment_status', ['completed', 'cancelled'])
                ->orderByDesc('id')
                ->paginate(12)
                ->withQueryString();

            return view('orders.history', ['orders' => $orders]);
        } catch (QueryException $e) {
            Log::error('Failed to load order history for user ' . $request->user()->id . ': ' . $e->getMessage());

            return redirect()->route('home')
                ->with('messages', ['We could not load your order history right now. Please try again.']);
        }
    }

    /** Cancel a pending order owned by the authenticated user. */
    public function cancel(Request $request, Order $order)
    {
        try {
            $order = $request->user()->orders()->findOrFail($order->id);

            if ($order->payment_status !== 'pending') {
                return redirect()->route('orders')
                    ->with('messages', ['only pending orders can be cancelled.']);
            }

            $order->payment_status = 'cancelled';
            $order->cleared_at = now();
            $order->save();

            return redirect()->route('orders')
                ->with('messages', ['order cancelled and moved to history.']);
        } catch (QueryException $e) {
            Log::error('Failed to cancel order ' . $order->id . ' for user ' . $request->user()->id . ': ' . $e->getMessage());

            return redirect()->route('orders')
                ->with('messages', ['We could not cancel your order right now. Please try again.']);
        }
    }
}
