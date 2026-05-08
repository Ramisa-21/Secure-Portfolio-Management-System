<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\RSA;
use App\Helpers\KeyManager;
use App\Models\UserRSAKey;

class ProjectController extends Controller
{
    // Show the form for creating a project
    public function create()
    {
        return view('projects.create');
    }

    // Store a newly created project
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technology_tags' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'github_link' => 'nullable|url',
            'live_demo_link' => 'nullable|url',
        ]);

        $project = new Project();

        $project->user_id = auth()->id();

        $user = auth()->user();

        // 🔑 Get ACTIVE RSA public key
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        $public = json_decode($key->public_key, true);

        // 🔐 Encrypt using ACTIVE RSA key
        $project->title = RSA::encrypt(
            $request->title,
            $public[0],
            $public[1]
        );

        $project->description = RSA::encrypt(
            $request->description,
            $public[0],
            $public[1]
        );

        $project->technology_tags = RSA::encrypt(
            $request->technology_tags,
            $public[0],
            $public[1]
        );

        $project->github_link = $request->github_link
            ? RSA::encrypt(
                $request->github_link,
                $public[0],
                $public[1]
            )
            : null;

        $project->live_demo_link = $request->live_demo_link
            ? RSA::encrypt(
                $request->live_demo_link,
                $public[0],
                $public[1]
            )
            : null;

        if ($request->hasFile('image')) {

            $path = $request->file('image')
                ->store('projects', 'public');

            $project->image = $path;
        }

        // 🔑 Save RSA key version used
        $project->key_version = $key->version;

        $project->save();

        return redirect()->back()
            ->with('success', 'Project uploaded successfully!');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);

        $user = auth()->user();

        // 🔑 Get correct RSA version
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('version', $project->key_version)
            ->first();

        $private = KeyManager::unprotectPrivateKey(
            $key->private_key
        );

        // 🔓 Decrypt
        $project->title = RSA::decrypt(
            $project->title,
            $private[0],
            $private[1]
        );

        $project->description = RSA::decrypt(
            $project->description,
            $private[0],
            $private[1]
        );

        $project->technology_tags = RSA::decrypt(
            $project->technology_tags,
            $private[0],
            $private[1]
        );

        if ($project->github_link) {

            $project->github_link = RSA::decrypt(
                $project->github_link,
                $private[0],
                $private[1]
            );
        }

        if ($project->live_demo_link) {

            $project->live_demo_link = RSA::decrypt(
                $project->live_demo_link,
                $private[0],
                $private[1]
            );
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $user = auth()->user();

        // 🔑 Get ACTIVE RSA key
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        $public = json_decode($key->public_key, true);

        // 🔐 Encrypt using latest RSA key
        $project->title = RSA::encrypt(
            $request->title,
            $public[0],
            $public[1]
        );

        $project->description = RSA::encrypt(
            $request->description,
            $public[0],
            $public[1]
        );

        $project->technology_tags = RSA::encrypt(
            $request->technology_tags,
            $public[0],
            $public[1]
        );

        if ($request->github_link) {

            $project->github_link = RSA::encrypt(
                $request->github_link,
                $public[0],
                $public[1]
            );
        }

        if ($request->live_demo_link) {

            $project->live_demo_link = RSA::encrypt(
                $request->live_demo_link,
                $public[0],
                $public[1]
            );
        }

        // 🔑 Update RSA version
        $project->key_version = $key->version;

        $project->save();

        return redirect('/dashboard')
            ->with('success', 'Project Updated');
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);

        $user = auth()->user();

        // 🔑 Get correct RSA version
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('version', $project->key_version)
            ->first();

        $private = KeyManager::unprotectPrivateKey(
            $key->private_key
        );

        try {

            // 🔓 Decrypt project data
            $project->title = RSA::decrypt(
                $project->title,
                $private[0],
                $private[1]
            );

            $project->description = RSA::decrypt(
                $project->description,
                $private[0],
                $private[1]
            );

            $project->technology_tags = RSA::decrypt(
                $project->technology_tags,
                $private[0],
                $private[1]
            );

            if ($project->github_link) {

                $project->github_link = RSA::decrypt(
                    $project->github_link,
                    $private[0],
                    $private[1]
                );
            }

            if ($project->live_demo_link) {

                $project->live_demo_link = RSA::decrypt(
                    $project->live_demo_link,
                    $private[0],
                    $private[1]
                );
            }

        } catch (\Exception $e) {

            $project->title = "Decryption Error";
        }

        return view('projects.show', compact('project'));
    }
}