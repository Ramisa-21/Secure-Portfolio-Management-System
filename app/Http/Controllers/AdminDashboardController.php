<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Blog;
use App\Models\UserRSAKey;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Helpers\RSA;
use App\Helpers\KeyManager;

class AdminDashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 🔑 Get Correct RSA Private Key
    |--------------------------------------------------------------------------
    */
    private function getPrivateKey($user, $version = null)
    {
        $key = UserRSAKey::where('user_id', $user->id)
            ->where(
                'version',
                $version ?? $user->key_version
            )
            ->first();

        if (!$key) {
            return null;
        }

        return KeyManager::unprotectPrivateKey(
            $key->private_key
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 🔑 Get Active RSA Public Key
    |--------------------------------------------------------------------------
    */
    private function getPublicKey($user)
    {
        $key = UserRSAKey::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$key) {
            return null;
        }

        return [
            'public' => json_decode(
                $key->public_key,
                true
            ),
            'version' => $key->version
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 📊 Admin Dashboard
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $admin = Auth::guard('admin')->user();

        $private = KeyManager::unprotectPrivateKey(
            $admin->private_key
        );

        $admin->name = RSA::decrypt(
            $admin->name,
            $private[0],
            $private[1]
        );

        $admin->email = RSA::decrypt(
            $admin->email,
            $private[0],
            $private[1]
        );

        $admin->contact_phone = $admin->contact_phone
            ? RSA::decrypt(
                $admin->contact_phone,
                $private[0],
                $private[1]
            )
            : null;

        $latestUsers = User::latest()
            ->take(10)
            ->get();

        foreach ($latestUsers as $user) {

            try {

                $private = $this->getPrivateKey($user);

                if (!$private) {
                    continue;
                }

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

            } catch (\Exception $e) {

                $user->name = "Decryption Error";
            }
        }

        $totalUsers = User::count();
        $totalProjects = Project::count();
        $totalBlogs = Blog::count();

        return view('admin.dashboard', compact(
            'admin',
            'latestUsers',
            'totalUsers',
            'totalProjects',
            'totalBlogs'
        ));
    }
    /*
    |--------------------------------------------------------------------------
    | 👤 View Admin Profile
    |--------------------------------------------------------------------------
    */
    public function viewProfile()
    {
        $admin = Auth::guard('admin')->user();

        try {

            /*
            |--------------------------------------------------------------------------
            | 🔓 Decrypt Admin Data
            |--------------------------------------------------------------------------
            */
            $private = KeyManager::unprotectPrivateKey(
                $admin->private_key
            );

            $admin->name = RSA::decrypt(
                $admin->name,
                $private[0],
                $private[1]
            );

            $admin->email = RSA::decrypt(
                $admin->email,
                $private[0],
                $private[1]
            );

            if ($admin->contact_phone) {

                $admin->contact_phone = RSA::decrypt(
                    $admin->contact_phone,
                    $private[0],
                    $private[1]
                );
            }

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Admin profile decryption failed'
            );
        }

        return view(
            'admin.profile.view',
            compact('admin')
        );
    }

        /*
    |--------------------------------------------------------------------------
    | 🚀 Projects List
    |--------------------------------------------------------------------------
    */
    public function projects()
    {
        $projects = Project::latest()
            ->paginate(10);

        foreach ($projects as $project) {

            try {

                if (!$project->user) {
                    continue;
                }

                $private = $this->getPrivateKey(
                    $project->user,
                    $project->key_version
                );

                if (!$private) {
                    continue;
                }

                $project->user->name = RSA::decrypt(
                    $project->user->name,
                    $private[0],
                    $private[1]
                );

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

                if ($project->technology_tags) {

                    $project->technology_tags = RSA::decrypt(
                        $project->technology_tags,
                        $private[0],
                        $private[1]
                    );
                }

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
        }

        return view(
            'admin.projects.index',
            compact('projects')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ✏ Edit Project
    |--------------------------------------------------------------------------
    */
    public function editProject($id)
    {
        $project = Project::findOrFail($id);

        try {

            $private = $this->getPrivateKey(
                $project->user,
                $project->key_version
            );

            if (!$private) {

                return back()->with(
                    'error',
                    'RSA key missing'
                );
            }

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

            if ($project->technology_tags) {

                $project->technology_tags = RSA::decrypt(
                    $project->technology_tags,
                    $private[0],
                    $private[1]
                );
            }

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

            return back()->with(
                'error',
                'Project decryption failed'
            );
        }

        return view(
            'admin.projects.edit',
            compact('project')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 💾 Update Project
    |--------------------------------------------------------------------------
    */
    public function updateProject(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'required|string',

            'technology_tags' => 'nullable|string',

            'github_link' => 'nullable|url',

            'live_demo_link' => 'nullable|url',
        ]);

        try {

            $keyData = $this->getPublicKey(
                $project->user
            );

            if (!$keyData) {

                return back()->with(
                    'error',
                    'RSA key missing'
                );
            }

            $public = $keyData['public'];

            $project->update([

                'title' => RSA::encrypt(
                    $request->title,
                    $public[0],
                    $public[1]
                ),

                'description' => RSA::encrypt(
                    $request->description,
                    $public[0],
                    $public[1]
                ),

                'technology_tags' => $request->technology_tags
                    ? RSA::encrypt(
                        $request->technology_tags,
                        $public[0],
                        $public[1]
                    )
                    : null,

                'github_link' => $request->github_link
                    ? RSA::encrypt(
                        $request->github_link,
                        $public[0],
                        $public[1]
                    )
                    : null,

                'live_demo_link' => $request->live_demo_link
                    ? RSA::encrypt(
                        $request->live_demo_link,
                        $public[0],
                        $public[1]
                    )
                    : null,

                'key_version' => $keyData['version'],
            ]);

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Encryption failed: ' . $e->getMessage()
            );
        }

        return redirect()
            ->route('admin.projects')
            ->with(
                'success',
                'Project updated successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ❌ Delete Project
    |--------------------------------------------------------------------------
    */
    public function deleteProject($id)
    {
        $project = Project::findOrFail($id);

        $project->delete();

        return redirect()
            ->route('admin.projects')
            ->with(
                'success',
                'Project deleted successfully!'
            );
    }
    /*
    |--------------------------------------------------------------------------
    | ✏ Edit Admin Profile
    |--------------------------------------------------------------------------
    */
    public function editProfile()
    {
        $admin = Auth::guard('admin')->user();

        try {

            /*
            |--------------------------------------------------------------------------
            | 🔓 Decrypt Admin Data
            |--------------------------------------------------------------------------
            */
            $private = KeyManager::unprotectPrivateKey(
                $admin->private_key
            );

            $admin->name = RSA::decrypt(
                $admin->name,
                $private[0],
                $private[1]
            );

            $admin->email = RSA::decrypt(
                $admin->email,
                $private[0],
                $private[1]
            );

            if ($admin->contact_phone) {

                $admin->contact_phone = RSA::decrypt(
                    $admin->contact_phone,
                    $private[0],
                    $private[1]
                );
            }

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Admin profile decryption failed'
            );
        }

        return view(
            'admin.profile.edit',
            compact('admin')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 📝 Blogs List
    |--------------------------------------------------------------------------
    */
    public function blogs()
    {
        $blogs = Blog::latest()
            ->paginate(10);

        foreach ($blogs as $blog) {

            try {

                if (!$blog->user) {
                    continue;
                }

                $private = $this->getPrivateKey(
                    $blog->user,
                    $blog->key_version
                );

                if (!$private) {
                    continue;
                }

                $blog->user->name = RSA::decrypt(
                    $blog->user->name,
                    $private[0],
                    $private[1]
                );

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
        }

        return view(
            'admin.blogs.index',
            compact('blogs')
        );
    }
    /*
    |--------------------------------------------------------------------------
    | 💾 Update Admin Profile
    |--------------------------------------------------------------------------
    */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        /*
        |--------------------------------------------------------------------------
        | ✅ Validation
        |--------------------------------------------------------------------------
        */
        $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email',

            'contact_phone' => 'nullable|string|max:30',
        ]);

        try {

            /*
            |--------------------------------------------------------------------------
            | 🔑 Get Admin PUBLIC Key
            |--------------------------------------------------------------------------
            */
            $public = json_decode(
                $admin->public_key,
                true
            );

            /*
            |--------------------------------------------------------------------------
            | 🔐 Encrypt Using PUBLIC KEY
            |--------------------------------------------------------------------------
            */
            $admin->name = RSA::encrypt(
                $request->name,
                $public[0],
                $public[1]
            );

            $admin->email = RSA::encrypt(
                $request->email,
                $public[0],
                $public[1]
            );

            $admin->contact_phone = $request->contact_phone
                ? RSA::encrypt(
                    $request->contact_phone,
                    $public[0],
                    $public[1]
                )
                : null;

            $admin->save();

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Admin profile update failed'
            );
        }

        return redirect()
            ->route('admin.profile.view')
            ->with(
                'success',
                'Admin profile updated successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ✏ Edit Blog
    |--------------------------------------------------------------------------
    */
    public function editBlog($id)
    {
        $blog = Blog::findOrFail($id);

        try {

            $private = $this->getPrivateKey(
                $blog->user,
                $blog->key_version
            );

            if ($private) {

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
            }

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Blog decryption failed'
            );
        }

        return view(
            'admin.blogs.form',
            compact('blog')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 💾 Update Blog
    |--------------------------------------------------------------------------
    */
    public function updateBlog(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([

            'title' => 'required|string|max:255',

            'content' => 'required|string',

            'category' => 'nullable|string',

            'external_link' => 'nullable|url',
        ]);

        try {

            $keyData = $this->getPublicKey(
                $blog->user
            );

            if (!$keyData) {

                return back()->with(
                    'error',
                    'RSA key missing'
                );
            }

            $public = $keyData['public'];

            $blog->update([

                'title' => RSA::encrypt(
                    $request->title,
                    $public[0],
                    $public[1]
                ),

                'content' => RSA::encrypt(
                    $request->content,
                    $public[0],
                    $public[1]
                ),

                'category' => $request->category
                    ? RSA::encrypt(
                        $request->category,
                        $public[0],
                        $public[1]
                    )
                    : null,

                'external_link' => $request->external_link
                    ? RSA::encrypt(
                        $request->external_link,
                        $public[0],
                        $public[1]
                    )
                    : null,

                'key_version' => $keyData['version'],
            ]);

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Encryption failed: ' . $e->getMessage()
            );
        }

        return redirect()
            ->route('admin.blogs')
            ->with(
                'success',
                'Blog updated successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ❌ Delete Blog
    |--------------------------------------------------------------------------
    */
    public function deleteBlog($id)
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        return redirect()
            ->route('admin.blogs')
            ->with(
                'success',
                'Blog deleted successfully!'
            );
    }
}