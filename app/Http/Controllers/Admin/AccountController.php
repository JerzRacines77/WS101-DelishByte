<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\Avatars;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.accounts.index', [
            'admins'    => Admin::orderBy('id')->get(),
            'currentId' => $request->user('admin')->id,
        ]);
    }

    public function create()
    {
        return view('admin.accounts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:50', 'regex:/^\S+$/', 'unique:admin,name'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.unique'        => 'username already exists!',
            'name.regex'         => 'the username cannot contain spaces!',
            'password.confirmed' => 'confirm password not matched!',
        ]);

        Admin::create($data); // password is hashed by the model

        return redirect()->route('admin.accounts')->with('messages', ['new admin registered!']);
    }

    public function destroy(Request $request, Admin $admin)
    {
        // Stops an admin from deleting themselves (and locking everyone out).
        if ($admin->id === $request->user('admin')->id) {
            return back()->with('messages', ['you cannot delete your own account!']);
        }

        $admin->delete();

        return back()->with('messages', ['admin account deleted!']);
    }

    public function profile(Request $request)
    {
        return view('admin.accounts.profile', ['admin' => $request->user('admin')]);
    }

    public function updateProfile(Request $request)
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:50', 'regex:/^\S+$/', Rule::unique('admin', 'name')->ignore($admin->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password:admin'],
            'password'         => ['nullable', 'required_with:current_password', Password::min(8), 'confirmed'],
            'avatar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar'    => ['nullable', 'boolean'],
        ], [
            'name.unique'                       => 'username already taken!',
            'name.regex'                        => 'the username cannot contain spaces!',
            'current_password.required_with'    => 'enter your old password to change it!',
            'current_password.current_password' => 'old password not matched!',
            'password.required_with'            => 'please enter a new password!',
            'password.confirmed'                => 'confirm password not matched!',
            'avatar.image'                      => 'please choose a jpg, png or webp picture!',
            'avatar.mimes'                      => 'please choose a jpg, png or webp picture!',
            'avatar.max'                        => 'the picture is too large (max 2 MB)!',
            'avatar.uploaded'                   => 'the picture could not be uploaded (max 2 MB)!',
        ]);

        $admin->name = $data['name'];

        if (! empty($data['password'])) {
            $admin->password = $data['password'];
        }

        // Profile picture: upload a new one, or remove the current one.
        $oldAvatar = $admin->avatar;
        $avatarChanged = false;

        if ($request->hasFile('avatar')) {
            $admin->avatar = Avatars::store($request->file('avatar'));
            $avatarChanged = true;
        } elseif ($request->boolean('remove_avatar')) {
            $admin->avatar = null;
            $avatarChanged = true;
        }

        $admin->save();

        if ($avatarChanged) {
            Avatars::delete($oldAvatar); // only after the new one was saved successfully
        }

        return back()->with('messages', ['profile updated!']);
    }
}
