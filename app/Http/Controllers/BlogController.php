<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Helpers\RSA;
use App\Helpers\KeyManager;
use App\Models\UserRSAKey;

class BlogController extends Controller
{
    // Show create form
    public function create()
    {
        return view('blogs.create');
    }

    // Store blog
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:255',
            'external_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $blog = new Blog();

        $blog->user_id = Auth::id();

        $user = Auth::user();

        // 🔑 Get ACTIVE RSA key
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        $public = json_decode($key->public_key, true);

        // 🔐 Encrypt data
        $blog->title = RSA::encrypt(
            $request->title,
            $public[0],
            $public[1]
        );

        $blog->content = RSA::encrypt(
            $request->content,
            $public[0],
            $public[1]
        );

        $blog->category = $request->category
            ? RSA::encrypt(
                $request->category,
                $public[0],
                $public[1]
            )
            : null;

        $blog->external_link = $request->external_link
            ? RSA::encrypt(
                $request->external_link,
                $public[0],
                $public[1]
            )
            : null;

        // 🖼 Upload image
        if ($request->hasFile('image')) {

            $path = $request->file('image')
                ->store('blogs', 'public');

            $blog->image = $path;
        }

        // 🔑 Save RSA key version used
        $blog->key_version = $key->version;

        $blog->save();

        return redirect()->back()
            ->with('success', 'Blog created successfully!');
    }

    // Edit blog
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        $user = Auth::user();

        // 🔑 Get correct RSA key version
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('version', $blog->key_version)
            ->first();

        $private = KeyManager::unprotectPrivateKey(
            $key->private_key
        );

        // 🔓 Decrypt data
        $blog->title = RSA::decrypt(
            $blog->title,
            $private[0],
            $private[1]
        );

        $blog->content = RSA::decrypt(
            $blog->content,
            $private[0],
            $private[1]
        );

        if ($blog->category) {

            $blog->category = RSA::decrypt(
                $blog->category,
                $private[0],
                $private[1]
            );
        }

        if ($blog->external_link) {

            $blog->external_link = RSA::decrypt(
                $blog->external_link,
                $private[0],
                $private[1]
            );
        }

        return view('blogs.edit', compact('blog'));
    }

    // Update blog
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:255',
            'external_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $blog = Blog::findOrFail($id);

        $user = Auth::user();

        // 🔑 Get ACTIVE RSA key
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        $public = json_decode($key->public_key, true);

        // 🔐 Encrypt updated data
        $blog->title = RSA::encrypt(
            $request->title,
            $public[0],
            $public[1]
        );

        $blog->content = RSA::encrypt(
            $request->content,
            $public[0],
            $public[1]
        );

        $blog->category = $request->category
            ? RSA::encrypt(
                $request->category,
                $public[0],
                $public[1]
            )
            : null;

        $blog->external_link = $request->external_link
            ? RSA::encrypt(
                $request->external_link,
                $public[0],
                $public[1]
            )
            : null;

        // 🖼 Update image
        if ($request->hasFile('image')) {

            if (
                $blog->image &&
                Storage::disk('public')->exists($blog->image)
            ) {
                Storage::disk('public')->delete($blog->image);
            }

            $path = $request->file('image')
                ->store('blogs', 'public');

            $blog->image = $path;
        }

        // 🔑 Save latest RSA version
        $blog->key_version = $key->version;

        $blog->save();

        return redirect('/dashboard')
            ->with('success', 'Blog updated successfully!');
    }

    // Show single blog
    public function show($id)
    {
        $blog = Blog::findOrFail($id);

        $user = Auth::user();

        // 🔑 Get correct RSA key version
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('version', $blog->key_version)
            ->first();

        $private = KeyManager::unprotectPrivateKey(
            $key->private_key
        );

        try {

            // 🔓 Decrypt data
            $blog->title = RSA::decrypt(
                $blog->title,
                $private[0],
                $private[1]
            );

            $blog->content = RSA::decrypt(
                $blog->content,
                $private[0],
                $private[1]
            );

            if ($blog->category) {

                $blog->category = RSA::decrypt(
                    $blog->category,
                    $private[0],
                    $private[1]
                );
            }

            if ($blog->external_link) {

                $blog->external_link = RSA::decrypt(
                    $blog->external_link,
                    $private[0],
                    $private[1]
                );
            }

        } catch (\Exception $e) {

            $blog->title = "Decryption Error";
        }

        return view('blogs.show', compact('blog'));
    }

    // Delete blog
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if (
            $blog->image &&
            Storage::disk('public')->exists($blog->image)
        ) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect('/dashboard')
            ->with('success', 'Blog deleted successfully!');
    }
}
