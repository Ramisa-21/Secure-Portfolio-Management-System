<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\User;
use App\Models\UserRSAKey;

use App\Helpers\RSA;
use App\Helpers\ECC;
use App\Helpers\KeyManager;

class CommentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 💬 Store Comment
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'content' => 'required|string|max:1000',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 👤 Sender & Receiver
        |--------------------------------------------------------------------------
        */
        $receiver = User::findOrFail($request->user_id);

        $sender = auth()->user()->fresh();

        /*
        |--------------------------------------------------------------------------
        | 🔑 Get Receiver ACTIVE RSA Key
        |--------------------------------------------------------------------------
        */
        $key = UserRSAKey::where('user_id', $receiver->id)
            ->where('is_active', true)
            ->first();

        if (!$key) {

            return back()->with(
                'error',
                'Receiver RSA key not found.'
            );
        }

        $public = json_decode($key->public_key, true);

        /*
        |--------------------------------------------------------------------------
        | 🔐 RSA Encrypt
        |--------------------------------------------------------------------------
        */
        $encrypted = RSA::encrypt(
            $request->content,
            $public[0],
            $public[1]
        );

        /*
        |--------------------------------------------------------------------------
        | ✍️ ECC Sign
        |--------------------------------------------------------------------------
        */
        $eccPrivate = KeyManager::unprotectECCPrivateKey(
            $sender->ecc_private_key
        );

        $signature = json_encode(
            ECC::sign(
                $request->content,
                $eccPrivate
            )
        );

        /*
        |--------------------------------------------------------------------------
        | 💾 Store Comment
        |--------------------------------------------------------------------------
        */
        Comment::create([

            /*
            |--------------------------------------------------------------------------
            | OLD SYSTEM COMPATIBILITY
            |--------------------------------------------------------------------------
            */
            'commenter_id' => auth()->id(),

            /*
            |--------------------------------------------------------------------------
            | NEW RSA ROTATION SYSTEM
            |--------------------------------------------------------------------------
            */
            'sender_id' => auth()->id(),

            'receiver_id' => $receiver->id,

            'content' => $encrypted,

            'signature' => $signature,

            'key_version' => $key->version,
        ]);

        return back()->with(
            'success',
            'Comment sent successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 📥 Inbox
    |--------------------------------------------------------------------------
    */
    public function inbox()
    {
        $user = auth()->user();

        $comments = Comment::where(
                'receiver_id',
                $user->id
            )
            ->latest()
            ->get();

        foreach ($comments as $comment) {

            /*
            |--------------------------------------------------------------------------
            | 🔑 Get Correct RSA Version
            |--------------------------------------------------------------------------
            */
            $key = UserRSAKey::where('user_id', $user->id)
                ->where('version', $comment->key_version)
                ->first();

            if (!$key) {

                $comment->content =
                    'RSA key version missing';

                continue;
            }

            $private = KeyManager::unprotectPrivateKey(
                $key->private_key
            );

            /*
            |--------------------------------------------------------------------------
            | 🔓 Decrypt Comment
            |--------------------------------------------------------------------------
            */
            try {

                $decrypted = RSA::decrypt(
                    $comment->content,
                    $private[0],
                    $private[1]
                );

                /*
                |--------------------------------------------------------------------------
                | ✍️ Verify ECC Signature
                |--------------------------------------------------------------------------
                */
                $sender = User::find($comment->sender_id);

                $eccPublic = json_decode(
                    $sender->ecc_public_key,
                    true
                );

                $signature = json_decode(
                    $comment->signature,
                    true
                );

                $verified = ECC::verify(
                    $decrypted,
                    $signature,
                    $eccPublic
                );

                $comment->content = $decrypted;

                $comment->verified = $verified;

            } catch (\Exception $e) {

                $comment->content =
                    'Decryption failed';

                $comment->verified = false;
            }
        }

        return view(
            'comments.inbox',
            compact('comments')
        );
    }
}