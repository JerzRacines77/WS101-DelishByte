<?php

namespace App\Http\Controllers;

use App\Support\Avatars;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'number'           => ['required', 'regex:/^[0-9]{7,11}$/', 'max:11', Rule::unique('users', 'number')->ignore($user->id)],
            // Password fields are optional: leave all three empty to keep the current password.
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password'         => ['nullable', 'required_with:current_password', Password::min(8), 'confirmed'],
            'avatar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar'    => ['nullable', 'boolean'],
        ], [
            'email.unique'                      => 'email already taken!',
            'number.unique'                     => 'number already taken!',
            'number.regex'                      => 'please enter a valid phone number!',
            'current_password.required_with'    => 'enter your old password to change it!',
            'current_password.current_password' => 'old password not matched!',
            'password.required_with'            => 'please enter a new password!',
            'password.confirmed'                => 'confirm password not matched!',
            'avatar.image'                      => 'please choose a jpg, png or webp picture!',
            'avatar.mimes'                      => 'please choose a jpg, png or webp picture!',
            'avatar.max'                        => 'the picture is too large (max 2 MB)!',
            'avatar.uploaded'                   => 'the picture could not be uploaded (max 2 MB)!',
        ]);

        $user->fill(Arr::only($data, ['name', 'email', 'number']));

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        // Profile picture: upload a new one, or remove the current one.
        $oldAvatar = $user->avatar;
        $avatarChanged = false;

        if ($request->hasFile('avatar')) {
            $user->avatar = Avatars::store($request->file('avatar'));
            $avatarChanged = true;
        } elseif ($request->boolean('remove_avatar')) {
            $user->avatar = null;
            $avatarChanged = true;
        }

        $user->save();

        if ($avatarChanged) {
            Avatars::delete($oldAvatar); // only after the new one was saved successfully
        }

        return redirect()->route('profile')->with('messages', ['profile updated!']);
    }

    public function editAddress()
    {
        return view('profile.address');
    }

    public function updateAddress(Request $request)
    {
        $data = $request->validate([
            'blklot'   => ['required', 'string', 'max:50'],
            'street'   => ['required', 'string', 'max:50'],
            'barangay' => ['required', 'string', 'max:50'],
            'city'     => ['required', 'string', 'max:50'],
            'country'  => ['required', 'string', 'max:50'],
            'pin_code' => ['required', 'digits_between:1,6'],
        ]);

        $request->user()->update([
            'address' => "{$data['blklot']}, {$data['street']}, {$data['barangay']}, {$data['city']}, {$data['country']} - {$data['pin_code']}",
        ]);

        return redirect()->route('profile')->with('messages', ['address saved!']);
    }
}
