<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public const STATUSES = ['pending', 'delivering', 'completed', 'cancelled'];

    /** Active orders. */
    public function index()
    {
        return view('admin.orders.index', [
            'orders'   => Order::active()->with('items')->orderByDesc('id')->paginate(12)->withQueryString(),
            'statuses' => self::STATUSES,
        ]);
    }

    /**
     * Cleared orders: a permanent, read-only record, filterable by the date the order was placed.
     *   - no dates      -> everything
     *   - one date      -> that single day
     *   - two dates     -> that range, both days included
     */
    public function history(Request $request)
    {
        $data = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to'   => ['nullable', 'date_format:Y-m-d'],
        ], [
            'from.date_format' => 'please pick a valid "from" date!',
            'to.date_format'   => 'please pick a valid "to" date!',
        ]);

        $from = $data['from'] ?? null;
        $to   = $data['to'] ?? null;

        // One date only = that single day.
        if ($from && ! $to) {
            $to = $from;
        } elseif ($to && ! $from) {
            $from = $to;
        }

        // Dates picked the wrong way round are simply swapped.
        if ($from && $to && $from > $to) {
            [$from, $to] = [$to, $from];
        }

        $query = Order::archived();

        if ($from) {
            $query->whereBetween('placed_on', [$from, $to]);
        }

        // Earnings = completed orders only. Everything else hasn't been paid/delivered yet.
        $ordersCount = (clone $query)->count();
        $earnings    = (clone $query)->where('payment_status', 'completed')->sum('total_price');
        $notDone     = (clone $query)->where('payment_status', '!=', 'completed')->sum('total_price');

        $rangeLabel = null;
        if ($from) {
            $fromText = Carbon::parse($from)->format('M j, Y');
            $toText   = Carbon::parse($to)->format('M j, Y');
            $rangeLabel = $from === $to ? $fromText : "{$fromText} to {$toText}";
        }

        return view('admin.orders.history', [
            'orders'      => $query->with(['items', 'user'])->orderByDesc('placed_on')->orderByDesc('id')->paginate(12)->withQueryString(),
            'from'        => $from,
            'to'          => $to,
            'rangeLabel'  => $rangeLabel,
            'ordersCount' => $ordersCount,
            'earnings'    => $earnings,
            'notDone'     => $notDone,
        ]);
    }

    public function update(Request $request, Order $order)
    {
        if ($order->cleared_at !== null) {
            return back()->with('messages', ['cleared orders are read-only!']);
        }

        $data = $request->validate([
            'payment_status' => ['required', Rule::in(self::STATUSES)],
        ], [
            'payment_status.required' => 'please choose a status!',
        ]);

        if ($data['payment_status'] === 'cancelled') {
            $data['cleared_at'] = now();
        }

        $order->update($data);

        return back()->with('messages', ['payment status updated!']);
    }

    /** Move an order from Orders to History. It is never deleted. */
    public function clear(Order $order)
    {
        if ($order->cleared_at === null) {
            $order->update(['cleared_at' => now()]);
        }

        return back()->with('messages', ['order cleared and moved to history!']);
    }
}
