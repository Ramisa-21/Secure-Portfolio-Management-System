<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Project;
use App\Models\Blog; 
use App\Models\Checklist;
use App\Helpers\KeyManager;
use App\Helpers\RSA;
use App\Http\Controllers\UserProfileController;
use App\Models\UserRSAKey;
class UserDashboardController extends Controller
{
    
    // Dashboard for logged-in user


    public function index(Request $request)
    {
        $user = Auth::user()->fresh();
        (new UserProfileController)->verifyMac($user);
        // 🔑 Get user's private key
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('version', $user->key_version)
            ->first();

        $private = KeyManager::unprotectPrivateKey(
            $key->private_key
        );

        // 🔓 Decrypt data BEFORE sending to view
        $user->name = RSA::decrypt($user->name, $private[0], $private[1]);
        $user->email = RSA::decrypt($user->email, $private[0], $private[1]);
        $user->bio = $user->bio ? RSA::decrypt($user->bio, $private[0], $private[1]) : null;
        $user->skills = $user->skills ? RSA::decrypt($user->skills, $private[0], $private[1]) : null;
        $user->experience = $user->experience ? RSA::decrypt($user->experience, $private[0], $private[1]) : null;
        $projects = $user->projects;

        foreach ($projects as $project) {
            try {
                $project->title = RSA::decrypt($project->title, $private[0], $private[1]);
                $project->description = RSA::decrypt($project->description, $private[0], $private[1]);
                $project->technology_tags = RSA::decrypt($project->technology_tags, $private[0], $private[1]);

                if ($project->github_link) {
                    $project->github_link = RSA::decrypt($project->github_link, $private[0], $private[1]);
                }

                if ($project->live_demo_link) {
                    $project->live_demo_link = RSA::decrypt($project->live_demo_link, $private[0], $private[1]);
                }

            } catch (\Exception $e) {
                $project->title = "Decryption Error";
            }
}
        
        $blogs = $user->blogs;
        foreach ($blogs as $blog) {
            try {
                $blog->title = RSA::decrypt($blog->title, $private[0], $private[1]);
                $blog->content = RSA::decrypt($blog->content, $private[0], $private[1]);

                if ($blog->category) {
                    $blog->category = RSA::decrypt($blog->category, $private[0], $private[1]);
                }

                if ($blog->external_link) {
                    $blog->external_link = RSA::decrypt($blog->external_link, $private[0], $private[1]);
                }

            } catch (\Exception $e) {
                $blog->title = "Decryption Error";
            }
        }
        $checklists = $user->checklists;

        return view('dashboard', compact('user', 'projects', 'blogs', 'checklists'));
    }

    // public function viewPublicProfile($userId)
    // {
    //     $user = User::findOrFail($userId);

    //     // 🔑 Get private key
    //     $private = json_decode(decrypt($user->private_key));

    //     // 🔓 Decrypt everything
    //     $user->name = RSA::decrypt($user->name, $private[0], $private[1]);
    //     $user->email = RSA::decrypt($user->email, $private[0], $private[1]);

    //     $user->bio = $user->bio ? RSA::decrypt($user->bio, $private[0], $private[1]) : null;
    //     $user->skills = $user->skills ? RSA::decrypt($user->skills, $private[0], $private[1]) : null;
    //     $user->experience = $user->experience ? RSA::decrypt($user->experience, $private[0], $private[1]) : null;

    //     $projects = Project::where('user_id', $userId)->get();
    //     $blogs = Blog::where('user_id', $userId)->get();

    //     return view('profile.public', compact('user', 'projects', 'blogs'));
    // }

        public function search(Request $request)
        {
            $query = $request->input('query');

            // Search projects for all users
            $projects = Project::where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('technology_tags', 'like', "%{$query}%")
                    ->with('user') 
                    ->get();

            // Search blogs for all users
            $blogs = Blog::where('title', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%")
                    ->orWhere('category', 'like', "%{$query}%")
                    ->with('user') 
                    ->get();
            foreach ($blogs as $blog) {
                try {
                    $private = json_decode(decrypt($blog->user->private_key));

                    $blog->title = RSA::decrypt($blog->title, $private[0], $private[1]);
                    $blog->content = RSA::decrypt($blog->content, $private[0], $private[1]);

                    if ($blog->category) {
                        $blog->category = RSA::decrypt($blog->category, $private[0], $private[1]);
                    }

                } catch (\Exception $e) {
                    $blog->title = "Decryption Error";
                }
            }
            $allUsers = User::all();

            $users = $allUsers->filter(function ($user) use ($query) {
                try {
                    $key = UserRSAKey::where('user_id', $user->id)
                        ->where('version', $user->key_version)
                        ->first();

                    $private = KeyManager::unprotectPrivateKey(
                        $key->private_key
                    );

                    if (!$private || !isset($private[0], $private[1])) {
                        return false;
                    }

                    $name = RSA::decrypt($user->name, $private[0], $private[1]);

                    return stripos($name, $query) !== false;

                } catch (\Exception $e) {
                    return false;
                }
            });
            foreach ($users as $user) {

                $key = UserRSAKey::where('user_id', $user->id)
                    ->where('version', $user->key_version)
                    ->first();

                $private = KeyManager::unprotectPrivateKey(
                    $key->private_key
                );

                foreach ($user->projects as $project) {
                    try {
                        $project->title = RSA::decrypt($project->title, $private[0], $private[1]);
                    } catch (\Exception $e) {
                        $project->title = "Decryption Error";
                    }
                }

                foreach ($user->blogs as $blog) {
                    try {
                        $blog->title = RSA::decrypt($blog->title, $private[0], $private[1]);

                        if ($blog->content) {
                            $blog->content = RSA::decrypt($blog->content, $private[0], $private[1]);
                        }

                        if ($blog->category) {
                            $blog->category = RSA::decrypt($blog->category, $private[0], $private[1]);
                        }

                    } catch (\Exception $e) {
                        $blog->title = "Decryption Error";
                    }
                }

                // decrypt user info
                $user->name = RSA::decrypt($user->name, $private[0], $private[1]);
                $user->email = RSA::decrypt($user->email, $private[0], $private[1]);
                return view('search_results', compact('projects', 'blogs', 'users', 'query'));
            }
        
        }
     
        public function updateChecklist(Request $request, $id)
        {
            $checklist = Checklist::findOrFail($id);
            $checklist->update(['completed' => $request->completed]);
            return response()->json(['success' => true]);
        }
        public function storeChecklist(Request $request)
        {
            $request->validate([
                'item' => 'required|string|max:255',  
                'completed' => 'required|boolean', 
            ]);

            // Store new checklist item
            $checklist = new Checklist();
            $checklist->user_id = auth()->id();  
            $checklist->item = $request->item;
            $checklist->completed = $request->completed;
            $checklist->save();

            return redirect()->route('dashboard');
        }



}