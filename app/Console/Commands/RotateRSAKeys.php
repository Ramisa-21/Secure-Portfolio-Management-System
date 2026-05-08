<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserRSAKey;
use App\Helpers\KeyManager;

class RotateRSAKeys extends Command
{
    protected $signature = 'rsa:rotate';

    protected $description = 'Rotate RSA keys every 24 hours';

    public function handle()
    {
        foreach (User::all() as $user) {

            UserRSAKey::where('user_id', $user->id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false
                ]);

            $keys = KeyManager::generateKeys();

            $version = UserRSAKey::where('user_id', $user->id)
                ->max('version') + 1;

            UserRSAKey::create([

                'user_id' => $user->id,

                'version' => $version,

                'public_key' =>
                    json_encode($keys['public']),

                'private_key' =>
                    KeyManager::protectPrivateKey(
                        $keys['private']
                    ),

                'is_active' => true,

                'expires_at' => now()->addDay(),
            ]);
        }

        $this->info('RSA keys rotated successfully.');
    }
}