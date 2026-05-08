<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // This is the correct import
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Helpers\RSA;
use App\Helpers\KeyManager;

class AdminLoginController extends Controller
{
    // Show the admin login form
    public function showLoginForm()
    {
        return view('auth.admin_login');
    }

    
    public function login(Request $request)
    {
         $admins = Admin::all();

        foreach ($admins as $admin) {

            // 🔓 decrypt private key
            $private = KeyManager::unprotectPrivateKey($admin->private_key);

            // 🔓 decrypt email
            $decryptedEmail = RSA::decrypt($admin->email, $private[0], $private[1]);

        // ✅ check credentials
            if ($decryptedEmail === $request->email && Hash::check($request->password, $admin->password)) {
                        // ✅ generate OTP
                $otp = rand(100000, 999999);

                // ⏱ expiry = 1 minute
                $expiry = now()->addMinute();

                // 💾 store in session
                session([
                    'admin_otp' => $otp,
                    'admin_otp_expiry' => $expiry,
                    'admin_2fa_user' => $admin
                ]);

                // 📧 send email
                \Mail::to($decryptedEmail)->send(new \App\Mail\OtpMail($otp));

                // 🔁 redirect to 2FA page
                return redirect()->route('admin.2fa.form');
            }
        }
       

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Show the admin registration form
    public function showRegistrationForm()
    {
        return view('auth.admin_register');
    }

    
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.login');
    }

    // Admin logout
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }





    public function show2FAForm()
    {
    return view('auth.admin_2fa');
    }

    public function verify2FA(Request $request)
    {
    $sessionOtp = session('admin_otp');
    $expiresAt = session('admin_otp_expiry');
    $admin = session('admin_2fa_user');

    if (!$sessionOtp || now()->gt($expiresAt)) {
        return back()->withErrors(['otp' => 'OTP expired']);
    }

    if ($request->otp != $sessionOtp) {
        return back()->withErrors(['otp' => 'Invalid OTP']);
    }

    Auth::guard('admin')->login($admin);

    
    session()->forget(['admin_otp', 'admin_otp_expiry', 'admin_2fa_user']);

    return redirect('admin/dashboard');
    }


}
