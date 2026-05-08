<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Helpers\RSA;
use App\Helpers\KeyManager;
use App\Models\UserRSAKey;

class UserProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 🔓 Decrypt User Data
    |--------------------------------------------------------------------------
    */
    private function decryptUserData($user)
    {
        // 🔑 Get correct RSA key version
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('version', $user->key_version)
            ->first();

        $private = KeyManager::unprotectPrivateKey(
            $key->private_key
        );

        $fields = [
            'name',
            'email',
            'bio',
            'contact_phone',
            'skills',
            'experience'
        ];

        foreach ($fields as $field) {

            if (!$user->$field) {
                continue;
            }

            $value = RSA::decrypt(
                $user->$field,
                $private[0],
                $private[1]
            );

            // 🚨 detect tampering
            if ($value === null || $value === false) {

                abort(403, 'Tampered encrypted data detected');
            }

            $user->$field = $value;
        }

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | 🔐 Verify MAC (Integrity Check)
    |--------------------------------------------------------------------------
    */
    public function verifyMac($user)
    {
        $secret = config('app.key');

        // 🔴 use ORIGINAL encrypted values
        $dataString =
            ($user->getOriginal('bio') ?? '') .
            ($user->getOriginal('skills') ?? '') .
            ($user->getOriginal('experience') ?? '') .
            ($user->getOriginal('contact_phone') ?? '');

        $newMac = hash_hmac('sha256', $dataString, $secret);

        if (
            !$user->data_mac ||
            !hash_equals($user->data_mac, $newMac)
        ) {
            abort(403, 'Data integrity compromised');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ✏ Edit Profile
    |--------------------------------------------------------------------------
    */
    public function edit()
    {
        $user = auth()->user();

        // 🔐 Verify MAC
        $this->verifyMac($user);

        // 🔓 Decrypt
        $user = $this->decryptUserData($user);

        return view('profile.edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | 👁 Full Profile View
    |--------------------------------------------------------------------------
    */
    public function fullView()
    {
        $user = auth()->user();

        // 🔐 Verify MAC
        $this->verifyMac($user);

        // 🔓 Decrypt
        $user = $this->decryptUserData($user);

        return view('profile.edit_full', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | 🔄 Update Profile
    |--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'contact_phone' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'skills' => 'nullable|string|max:1000',
            'experience' => 'nullable|string|max:1000',
        ]);

        // 🔑 Get ACTIVE RSA key
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        $public = json_decode($key->public_key, true);

        // 🔐 Encrypt data
        $user->name = RSA::encrypt(
            $request->name,
            $public[0],
            $public[1]
        );

        $user->bio = $request->bio
            ? RSA::encrypt(
                $request->bio,
                $public[0],
                $public[1]
            )
            : null;

        $user->contact_phone = $request->contact_phone
            ? RSA::encrypt(
                $request->contact_phone,
                $public[0],
                $public[1]
            )
            : null;

        $user->skills = $request->skills
            ? RSA::encrypt(
                $request->skills,
                $public[0],
                $public[1]
            )
            : null;

        $user->experience = $request->experience
            ? RSA::encrypt(
                $request->experience,
                $public[0],
                $public[1]
            )
            : null;

        /*
        |--------------------------------------------------------------------------
        | 🔐 Generate MAC
        |--------------------------------------------------------------------------
        */
        $secret = config('app.key');

        $dataString =
            ($user->bio ?? '') .
            ($user->skills ?? '') .
            ($user->experience ?? '') .
            ($user->contact_phone ?? '');

        $mac = hash_hmac('sha256', $dataString, $secret);

        $user->data_mac = $mac;

        /*
        |--------------------------------------------------------------------------
        | 🖼 Handle Profile Picture
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('profile_picture')) {

            if (
                $user->profile_picture &&
                Storage::exists($user->profile_picture)
            ) {
                Storage::delete($user->profile_picture);
            }

            $path = $request->file('profile_picture')
                ->store('profiles', 'public');

            $user->profile_picture = $path;
        }

        // 🔑 IMPORTANT:
        // Save RSA key version used
        $user->key_version = $key->version;

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Profile updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 🔑 Change Password
    |--------------------------------------------------------------------------
    */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if (
            !Hash::check(
                $request->current_password,
                $user->password
            )
        ) {
            return back()->withErrors([
                'current_password' =>
                    'Current password does not match.'
            ]);
        }

        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Password updated successfully.'
            );
    }
}