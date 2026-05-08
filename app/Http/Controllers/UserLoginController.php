<?php

namespace App\Http\Controllers;

use App\Helpers\ECC;
use App\Helpers\RSA;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Helpers\KeyManager;
use App\Models\UserRSAKey;

class UserLoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('auth.user_login');
    }

    // 🔐 LOGIN (per-user key)
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $users = User::all();

        foreach ($users as $user) {
            // Get user's private key
            $key = UserRSAKey::where('user_id', $user->id)
                ->where('version', $user->key_version)
                ->first();

            $private = KeyManager::unprotectPrivateKey(
                $key->private_key
            );
            // Decrypt stored email
            $decryptedEmail = RSA::decrypt($user->email, $private[0], $private[1]);

            // Match email + password
            if ($decryptedEmail === $request->email && Hash::check($request->password, $user->password)) {
                        // 🔥 Generate OTP
                $otp = rand(100000, 999999);

                // 🔥 Generate secure token
                $token = bin2hex(random_bytes(16));

                // 🔥 Store in session (NOT DB)
                session([
                    '2fa_user_id' => $user->id,
                    '2fa_otp' => $otp,
                    '2fa_token' => $token,
                    '2fa_expires_at' => now()->addMinute()
                ]);

                Mail::to($request->email)->send(new OtpMail($otp));

                return redirect()->route('2fa.form')->with('success', 'OTP sent to your email');

                // TEMP: show OTP (later you can email it)
                
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }
    

    public function verify2FA(Request $request)
    {
        $request->validate([
            'otp' => 'required'
        ]);

        $sessionOtp = session('2fa_otp');
        $userId = session('2fa_user_id');
        $expires = session('2fa_expires_at');

        // Expiry check
        if (now()->gt($expires)) {
            return back()->withErrors(['otp' => 'OTP expired']);
        }

        // OTP check
        if ($request->otp != $sessionOtp) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        $user = \App\Models\User::find($userId);

        Auth::login($user);

        session()->forget(['2fa_otp', '2fa_user_id', '2fa_expires_at']);

        return redirect()->intended('dashboard');
    }




    // Show registration form
    public function showRegistrationForm()
    {
        return view('auth.user_register');
    }

    // 🔐 REGISTER (per-user key)
    public function register(Request $request)
    {
        // ✅ Step 1: Validate FIRST
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // 🔑 Step 2: Generate keys for THIS user
        $keys = KeyManager::generateKeys();
        $public = $keys['public'];
        $private = $keys['private'];
        $eccKeys = KeyManager::generateECCKeys();
        // dd($eccKeys);
        // 🔐 Step 3: Encrypt data
        $encryptedName = RSA::encrypt($request->name, $public[0], $public[1]);
        $encryptedEmail = RSA::encrypt($request->email, $public[0], $public[1]);
        
        $secret = config('app.key');

        // 🔐 Create data string (same as verifyMac)
        $dataString =
            '' .  // bio
            '' .  // skills
            '' .  // experience
            '';   // contact_phone

        $dataMac = hash_hmac('sha256', $dataString, $secret);
        

        // 💾 Step 4: Store everything

        $user = User::create([

        'name' => $encryptedName,

        'email' => $encryptedEmail,

        'password' => Hash::make($request->password),

        'skills' => null,

        'experience' => null,

        'ecc_public_key' => json_encode($eccKeys['public']),

        'ecc_private_key' => KeyManager::protectECCPrivateKey($eccKeys['private']),

        'data_mac' => $dataMac,

        'key_version' => 1,
    ]);
    UserRSAKey::create([

        'user_id' => $user->id,

        'version' => 1,

        'public_key' =>
            json_encode($public),

        'private_key' =>
            KeyManager::protectPrivateKey($private),

        'is_active' => true,

        'expires_at' => now()->addDay(),
    ]);
        return redirect()->route('user.login')->with('success', 'Registered successfully!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('user.login');
    }

    public function show2FAForm()
    {
        return view('auth.2fa');
    }

}