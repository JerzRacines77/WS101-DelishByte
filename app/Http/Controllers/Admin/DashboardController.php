<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Order totals include cleared orders, so clearing never changes your sales numbers.
        return view('admin.dashboard', [
            'admin'          => $request->user('admin'),
            'totalPendings'  => Order::where('payment_status', 'pending')->sum('total_price'),
            'totalCompletes' => Order::where('payment_status', 'completed')->sum('total_price'),
            'ordersCount'    => Order::count(),
            'historyCount'   => Order::archived()->count(),
            'productsCount'  => Product::listed()->count(),
            'hiddenCount'    => Product::unlisted()->count(),
            'usersCount'     => User::count(),
            'adminsCount'    => Admin::count(),
            'messagesCount'  => Message::where('unread_by_admin', true)->count(),
        ]);
    }
}
