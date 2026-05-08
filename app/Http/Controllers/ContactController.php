<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\User;
use App\Models\UserRSAKey;

use App\Helpers\RSA;
use App\Helpers\ECC;
use App\Helpers\KeyManager;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 📥 Inbox
    |--------------------------------------------------------------------------
    */
    public function inbox()
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | 📩 Get Received Comments
        |--------------------------------------------------------------------------
        */
        $messages = Comment::where(
                'receiver_id',
                $user->id
            )
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 🔓 Decrypt Messages
        |--------------------------------------------------------------------------
        */
        foreach ($messages as $message) {

            try {

                /*
                |--------------------------------------------------------------------------
                | 🔑 Get Receiver RSA Key
                |--------------------------------------------------------------------------
                */
                $key = UserRSAKey::where('user_id', $user->id)
                    ->where('version', $message->key_version)
                    ->first();

                if (!$key) {

                    $message->content =
                        'RSA key missing';

                    continue;
                }

                $private = KeyManager::unprotectPrivateKey(
                    $key->private_key
                );

                /*
                |--------------------------------------------------------------------------
                | 🔓 RSA Decrypt Message
                |--------------------------------------------------------------------------
                */
                $decrypted = RSA::decrypt(
                    $message->content,
                    $private[0],
                    $private[1]
                );

                /*
                |--------------------------------------------------------------------------
                | 👤 Sender
                |--------------------------------------------------------------------------
                */
                $sender = User::find(
                    $message->sender_id
                );

                /*
                |--------------------------------------------------------------------------
                | 🔑 Sender RSA Key
                |--------------------------------------------------------------------------
                */
                $senderKey = UserRSAKey::where(
                        'user_id',
                        $sender->id
                    )
                    ->where(
                        'version',
                        $sender->key_version
                    )
                    ->first();

                if ($senderKey) {

                    $senderPrivate =
                        KeyManager::unprotectPrivateKey(
                            $senderKey->private_key
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | 🔓 Decrypt Sender Name
                    |--------------------------------------------------------------------------
                    */
                    $sender->name = RSA::decrypt(
                        $sender->name,
                        $senderPrivate[0],
                        $senderPrivate[1]
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | ✍️ Verify ECC Signature
                |--------------------------------------------------------------------------
                */
                $eccPublic = json_decode(
                    $sender->ecc_public_key,
                    true
                );

                $signature = json_decode(
                    $message->signature,
                    true
                );

                $verified = ECC::verify(
                    $decrypted,
                    $signature,
                    $eccPublic
                );

                /*
                |--------------------------------------------------------------------------
                | ✅ Attach Results
                |--------------------------------------------------------------------------
                */
                $message->content = $decrypted;

                $message->verified = $verified;

                $message->sender = $sender;

            } catch (\Exception $e) {

                $message->content =
                    'Decryption failed';

                $message->verified = false;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 📤 Return View
        |--------------------------------------------------------------------------
        */
        return view(
            'messages.inbox',
            [
                'comments' => $messages
            ]
        );
    }
}