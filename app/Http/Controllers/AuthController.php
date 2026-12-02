<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:100', 'unique:users,email'],
            'number'   => ['required', 'regex:/^[0-9]{7,11}$/', 'max:11', 'unique:users,number'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique'       => 'email already exists!',
            'number.unique'      => 'number already exists!',
            'number.regex'       => 'please enter a valid phone number!',
            'password.confirmed' => 'confirm password not matched!',
        ]);

        $user = User::create($data); // the password is hashed automatically by the model

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('messages', ['welcome, ' . $user->name . '!']);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // The old site stored unsalted SHA1 passwords (40 hex characters). If an account
        // from the old database still has one, check it the old way and, if it matches,
        // upgrade it to a proper bcrypt hash right now. Nothing changes for the user.
        $user = User::where('email', $credentials['email'])->first();

        if ($user && preg_match('/^[a-f0-9]{40}$/i', $user->password)) {
            if (! hash_equals(strtolower($user->password), sha1($credentials['password']))) {
                return $this->failedLogin();
            }

            $user->password = $credentials['password']; // hashed by the model
            $user->save();
        }

        if (! Auth::attempt($credentials)) {
            return $this->failedLogin();
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('messages', ['you have been logged out.']);
    }

    private function failedLogin()
    {
        return back()
            ->withErrors(['email' => 'Incorrect email or password!'])
            ->onlyInput('email');
    }
}
