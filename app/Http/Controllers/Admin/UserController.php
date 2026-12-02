<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::orderBy('id')->paginate(12)->withQueryString(),
        ]);
    }

    public function destroy(User $user)
    {
        // The user's cart goes away, but their orders are KEPT so the order
        // history stays a complete record (each order stores the customer's
        // name, phone, email and address, so it still makes sense).
        DB::transaction(function () use ($user) {
            $user->cartItems()->delete();
            $user->delete();
        });

        return back()->with('messages', ['user account deleted! (their orders were kept in your records)']);
    }
}
