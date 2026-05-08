<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\UserRSAKey;

use App\Helpers\RSA;
use App\Helpers\KeyManager;

class UserSearchController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 🔍 Show Search Page
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        return view(
            'admin.users.search'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 🔍 Handle User Search
    |--------------------------------------------------------------------------
    */
    public function search(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | ✅ Validation
        |--------------------------------------------------------------------------
        */
        $request->validate([

            'name' => 'required|string|max:255',
        ]);

        $searchName = strtolower(
            trim($request->name)
        );

        /*
        |--------------------------------------------------------------------------
        | 👥 Get All Users
        |--------------------------------------------------------------------------
        */
        $users = User::all();

        foreach ($users as $user) {

            try {

                /*
                |--------------------------------------------------------------------------
                | 🔑 Get RSA Key
                |--------------------------------------------------------------------------
                */
                $key = UserRSAKey::where(
                    'user_id',
                    $user->id
                )
                ->where(
                    'version',
                    $user->key_version
                )
                ->first();

                if (!$key) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 🔓 Decrypt Name
                |--------------------------------------------------------------------------
                */
                $private = KeyManager::unprotectPrivateKey(
                    $key->private_key
                );

                $decryptedName = RSA::decrypt(
                    $user->name,
                    $private[0],
                    $private[1]
                );

                /*
                |--------------------------------------------------------------------------
                | ✅ Match Found
                |--------------------------------------------------------------------------
                */
                if (
                    str_contains(
                        strtolower($decryptedName),
                        $searchName
                    )
                ) {

                    return redirect()->route(
                        'profile.public',
                        ['user' => $user->id]
                    );
                }

            } catch (\Exception $e) {

                continue;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ❌ User Not Found
        |--------------------------------------------------------------------------
        */
        return back()->with(
            'error',
            'User not found'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ✏ Edit User
    |--------------------------------------------------------------------------
    */
    public function editUser(User $user)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | 🔑 Get Correct RSA Key
            |--------------------------------------------------------------------------
            */
            $key = UserRSAKey::where(
                'user_id',
                $user->id
            )
            ->where(
                'version',
                $user->key_version
            )
            ->first();

            if (!$key) {

                return back()->with(
                    'error',
                    'RSA key missing'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 🔓 Decrypt User Data
            |--------------------------------------------------------------------------
            */
            $private = KeyManager::unprotectPrivateKey(
                $key->private_key
            );

            $user->name = RSA::decrypt(
                $user->name,
                $private[0],
                $private[1]
            );

            $user->email = RSA::decrypt(
                $user->email,
                $private[0],
                $private[1]
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'User decryption failed'
            );
        }

        return view(
            'admin.users.edit',
            compact('user')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ❌ Delete User
    |--------------------------------------------------------------------------
    */
    public function deleteUser(User $user)
    {
        $user->delete();

        return redirect()
            ->route('admin.users.manage')
            ->with(
                'success',
                'User deleted successfully'
            );
    }
}