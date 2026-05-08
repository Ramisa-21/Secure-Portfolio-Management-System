<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\UserRSAKey;

use App\Helpers\RSA;
use App\Helpers\KeyManager;

use PDF;

class UserManagementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 🔑 Get Correct RSA Private Key
    |--------------------------------------------------------------------------
    */
    private function getPrivateKey($user, $version = null)
    {
        $key = UserRSAKey::where('user_id', $user->id)
            ->where(
                'version',
                $version ?? $user->key_version
            )
            ->first();

        if (!$key) {
            return null;
        }

        return KeyManager::unprotectPrivateKey(
            $key->private_key
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 🔑 Get Active RSA Public Key
    |--------------------------------------------------------------------------
    */
    private function getPublicKey($user)
    {
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$key) {
            return null;
        }

        return [
            'public' => json_decode(
                $key->public_key,
                true
            ),
            'version' => $key->version
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 👥 Show Users
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $users = User::all();

        foreach ($users as $user) {

            try {

                $private = $this->getPrivateKey($user);

                if (!$private) {
                    continue;
                }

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

                $user->name = "Decryption Error";

                $user->email = "Decryption Error";
            }
        }

        return view(
            'admin.users.manage',
            compact('users')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ➕ Add User
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 🔑 Generate RSA Keys
        |--------------------------------------------------------------------------
        */
        $rsa = RSA::generateKeys();

        $public = $rsa['public'];

        $private = $rsa['private'];

        /*
        |--------------------------------------------------------------------------
        | 🔐 Encrypt User Data
        |--------------------------------------------------------------------------
        */
        $encryptedName = RSA::encrypt(
            $request->name,
            $public[0],
            $public[1]
        );

        $encryptedEmail = RSA::encrypt(
            $request->email,
            $public[0],
            $public[1]
        );

        /*
        |--------------------------------------------------------------------------
        | 👤 Create User
        |--------------------------------------------------------------------------
        */
        $user = User::create([

            'name' => $encryptedName,

            'email' => $encryptedEmail,

            'password' => Hash::make(
                $request->password
            ),

            'key_version' => 1,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 🔑 Store RSA Keys
        |--------------------------------------------------------------------------
        */
        UserRSAKey::create([

            'user_id' => $user->id,

            'version' => 1,

            'public_key' => json_encode(
                $public
            ),

            'private_key' =>
                KeyManager::protectPrivateKey(
                    $private
                ),

            'is_active' => true,

            'expires_at' => now()->addDay(),
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'User added successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ✏ Update User
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        try {

            /*
            |--------------------------------------------------------------------------
            | 🔑 Get ACTIVE RSA Key
            |--------------------------------------------------------------------------
            */
            $keyData = $this->getPublicKey($user);

            if (!$keyData) {

                return back()->with(
                    'error',
                    'RSA key missing'
                );
            }

            $public = $keyData['public'];

            /*
            |--------------------------------------------------------------------------
            | 🔐 Encrypt Updated Data
            |--------------------------------------------------------------------------
            */
            $user->name = RSA::encrypt(
                $request->name,
                $public[0],
                $public[1]
            );

            $user->email = RSA::encrypt(
                $request->email,
                $public[0],
                $public[1]
            );

            /*
            |--------------------------------------------------------------------------
            | 🔑 Save New Key Version
            |--------------------------------------------------------------------------
            */
            $user->key_version =
                $keyData['version'];

            if ($request->password) {

                $user->password = Hash::make(
                    $request->password
                );
            }

            $user->save();

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Encryption failed'
            );
        }

        return redirect()
            ->back()
            ->with(
                'success',
                'User updated successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ❌ Delete User
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'User deleted successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 📄 Download Form
    |--------------------------------------------------------------------------
    */
    public function showDownloadForm()
    {
        return view(
            'admin.users.download'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 📥 Download Portfolio PDF
    |--------------------------------------------------------------------------
    */
    public function downloadPortfolioByName(
        Request $request
    ) {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $users = User::all();

        $matchedUser = null;

        foreach ($users as $user) {

            try {

                /*
                |--------------------------------------------------------------------------
                | 🔑 Get Correct RSA Key
                |--------------------------------------------------------------------------
                */
                $private = $this->getPrivateKey(
                    $user
                );

                if (!$private) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 🔓 Decrypt User
                |--------------------------------------------------------------------------
                */
                $decryptedName = RSA::decrypt(
                    $user->name,
                    $private[0],
                    $private[1]
                );

                /*
                |--------------------------------------------------------------------------
                | ✅ Match User
                |--------------------------------------------------------------------------
                */
                if (
                    stripos(
                        $decryptedName,
                        $request->name
                    ) !== false
                ) {

                    $user->name = $decryptedName;

                    $user->email = RSA::decrypt(
                        $user->email,
                        $private[0],
                        $private[1]
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | 🔓 Decrypt Projects
                    |--------------------------------------------------------------------------
                    */
                    foreach ($user->projects as $project) {

                        try {

                            $projectPrivate =
                                $this->getPrivateKey(
                                    $user,
                                    $project->key_version
                                );

                            if (!$projectPrivate) {
                                continue;
                            }

                            $project->title = RSA::decrypt(
                                $project->title,
                                $projectPrivate[0],
                                $projectPrivate[1]
                            );

                            $project->description = RSA::decrypt(
                                $project->description,
                                $projectPrivate[0],
                                $projectPrivate[1]
                            );

                        } catch (\Exception $e) {

                            $project->title =
                                "Decryption Error";
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 🔓 Decrypt Blogs
                    |--------------------------------------------------------------------------
                    */
                    foreach ($user->blogs as $blog) {

                        try {

                            $blogPrivate =
                                $this->getPrivateKey(
                                    $user,
                                    $blog->key_version
                                );

                            if (!$blogPrivate) {
                                continue;
                            }

                            $blog->title = RSA::decrypt(
                                $blog->title,
                                $blogPrivate[0],
                                $blogPrivate[1]
                            );

                            $blog->content = RSA::decrypt(
                                $blog->content,
                                $blogPrivate[0],
                                $blogPrivate[1]
                            );

                        } catch (\Exception $e) {

                            $blog->title =
                                "Decryption Error";
                        }
                    }

                    $matchedUser = $user;

                    break;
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
        if (!$matchedUser) {

            return back()->with(
                'error',
                'User not found'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 📄 Generate PDF
        |--------------------------------------------------------------------------
        */
        $pdf = PDF::loadView(
            'admin.users.portfolio',
            [
                'userData' => $matchedUser
            ]
        );

        return $pdf->download(
            $matchedUser->name .
            '_Portfolio.pdf'
        );
    }
}