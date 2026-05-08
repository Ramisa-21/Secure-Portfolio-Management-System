<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use App\Helpers\RSA;
use App\Helpers\KeyManager;
class AdminsTableSeeder extends Seeder
{
    public function run()
    {
        // 🔑 Generate RSA keys
        $keys = KeyManager::generateKeys();
        $public = $keys['public'];
        $private = $keys['private'];

        // 🔐 Encrypt email using RSA
        $encryptedEmail = RSA::encrypt('shahriarrrz@gmail.com', $public[0], $public[1]);

        // 💾 Store admin
        Admin::create([
            'name' => RSA::encrypt('Shahriar Arko', $public[0], $public[1]),
            'email' => $encryptedEmail,
            'password' => Hash::make('admin123'), // salted automatically
            'public_key' => json_encode($public),
            'private_key' => KeyManager::protectPrivateKey($private),
        ]);
    }
}