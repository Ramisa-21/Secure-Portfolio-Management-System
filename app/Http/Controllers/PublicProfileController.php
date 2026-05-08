<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRSAKey;
use App\Helpers\RSA;
use App\Helpers\KeyManager;

class PublicProfileController extends Controller
{
    public function viewPublicProfile(User $user)
    {
        /*
        |--------------------------------------------------------------------------
        | 🔑 Get Correct RSA Key Version
        |--------------------------------------------------------------------------
        */
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('version', $user->key_version)
            ->first();

        if (!$key) {
            abort(500, 'RSA key version not found.');
        }

        $private = KeyManager::unprotectPrivateKey(
            $key->private_key
        );

        /*
        |--------------------------------------------------------------------------
        | 🔓 Decrypt Projects
        |--------------------------------------------------------------------------
        */
        foreach ($user->projects as $project) {

            try {

                $projectKey = UserRSAKey::where('user_id', $user->id)
                    ->where('version', $project->key_version)
                    ->first();

                if (!$projectKey) {
                    continue;
                }

                $projectPrivate = KeyManager::unprotectPrivateKey(
                    $projectKey->private_key
                );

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

                $project->technology_tags = RSA::decrypt(
                    $project->technology_tags,
                    $projectPrivate[0],
                    $projectPrivate[1]
                );

                if ($project->github_link) {

                    $project->github_link = RSA::decrypt(
                        $project->github_link,
                        $projectPrivate[0],
                        $projectPrivate[1]
                    );
                }

                if ($project->live_demo_link) {

                    $project->live_demo_link = RSA::decrypt(
                        $project->live_demo_link,
                        $projectPrivate[0],
                        $projectPrivate[1]
                    );
                }

            } catch (\Exception $e) {

                $project->title = "Decryption Error";
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 🔓 Decrypt Blogs
        |--------------------------------------------------------------------------
        */
        foreach ($user->blogs as $blog) {

            try {

                $blogKey = UserRSAKey::where('user_id', $user->id)
                    ->where('version', $blog->key_version)
                    ->first();

                if (!$blogKey) {
                    continue;
                }

                $blogPrivate = KeyManager::unprotectPrivateKey(
                    $blogKey->private_key
                );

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

                if ($blog->category) {

                    $blog->category = RSA::decrypt(
                        $blog->category,
                        $blogPrivate[0],
                        $blogPrivate[1]
                    );
                }

                if ($blog->external_link) {

                    $blog->external_link = RSA::decrypt(
                        $blog->external_link,
                        $blogPrivate[0],
                        $blogPrivate[1]
                    );
                }

            } catch (\Exception $e) {

                $blog->title = "Decryption Error";
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 🔓 Decrypt User Profile
        |--------------------------------------------------------------------------
        */
        try {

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

            $user->bio = $user->bio
                ? RSA::decrypt(
                    $user->bio,
                    $private[0],
                    $private[1]
                )
                : null;

            $user->skills = $user->skills
                ? RSA::decrypt(
                    $user->skills,
                    $private[0],
                    $private[1]
                )
                : null;

            $user->experience = $user->experience
                ? RSA::decrypt(
                    $user->experience,
                    $private[0],
                    $private[1]
                )
                : null;

            $user->contact_phone = $user->contact_phone
                ? RSA::decrypt(
                    $user->contact_phone,
                    $private[0],
                    $private[1]
                )
                : null;

        } catch (\Exception $e) {

            $user->name = "Decryption Error";
        }

        return view('profile.public', [
            'user' => $user,
            'projects' => $user->projects,
            'blogs' => $user->blogs,
        ]);
    }
}