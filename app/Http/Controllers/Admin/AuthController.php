<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name'     => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Accounts imported from the old site have an unsalted SHA1 password.
        // If it matches, upgrade it to bcrypt right now.
        $admin = Admin::where('name', $credentials['name'])->first();

        if ($admin && preg_match('/^[a-f0-9]{40}$/i', $admin->password)) {
            if (! hash_equals(strtolower($admin->password), sha1($credentials['password']))) {
                return $this->failedLogin();
            }

            $admin->password = $credentials['password']; // hashed by the model
            $admin->save();
        }

        if (! Auth::guard('admin')->attempt($credentials)) {
            return $this->failedLogin();
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        // Invalidate the entire session to ensure no admin guard data lingers.
        // This also logs out any customer session on the same browser, which is
        // the safe default — an admin should not stay silently authenticated
        // after explicitly clicking "logout".
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('messages', ['you have been logged out.']);
    }

    private function failedLogin()
    {
        return back()
            ->withErrors(['name' => 'Incorrect credentials'])
            ->onlyInput('name');
    }
}
