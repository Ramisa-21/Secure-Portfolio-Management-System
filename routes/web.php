<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\UserDashboardController; 
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ResourceHubController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\UserSearchController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CommentController;


// User dashboard blogs
Route::middleware(['auth'])->group(function() {
    Route::get('/dashboard/blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
    Route::post('/blogs/store', [BlogController::class, 'store'])->name('blogs.store');
});

// Public blog view

Route::get('/dashboard', [BlogController::class, 'showDashboard'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/dashboard', [ProjectController::class, 'showDashboard'])->name('dashboard');
    
});





// User Login / Register
Route::get('login', [UserLoginController::class, 'showLoginForm'])->name('user.login');
// Route::get('login', [UserLoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [UserLoginController::class, 'login'])->name('user.login.submit');
Route::get('register', [UserLoginController::class, 'showRegistrationForm'])->name('user.register');
Route::post('register', [UserLoginController::class, 'register'])->name('user.register.submit');
Route::post('logout', [UserLoginController::class, 'logout'])->name('user.logout');

// User Dashboard 
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    
});


// Admin Routes 
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('login.submit');
    // Route::get('register', [AdminLoginController::class, 'showRegistrationForm'])->name('register');
    // Route::post('register', [AdminLoginController::class, 'register'])->name('register.submit');
    Route::post('logout', [AdminLoginController::class, 'logout'])->name('logout');

    // Resource Hub Management
    Route::get('/resources/manage', [ResourceHubController::class, 'manage'])->name('resources.manage');
    Route::post('/resources/add', [ResourceHubController::class, 'add'])->name('resource.add');
    
    Route::post('/resources/update/{index}', [ResourceHubController::class, 'update'])->name('resource.update');

    Route::delete('/resources/delete/{index}', [ResourceHubController::class, 'destroy'])->name('resource.delete');

});

// Admin dashboard route
Route::middleware('auth:admin')->get('admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
// Admin blogs management
Route::get('blogs', [AdminDashboardController::class, 'blogs'])->name('admin.blogs');
Route::get('blogs/create', [AdminDashboardController::class, 'createBlog'])->name('admin.blogs.create');
Route::post('blogs', [AdminDashboardController::class, 'storeBlog'])->name('admin.blogs.store');
Route::get('blogs/{id}/edit', [AdminDashboardController::class, 'editBlog'])->name('admin.blogs.edit');
Route::put('blogs/{id}', [AdminDashboardController::class, 'updateBlog'])->name('admin.blogs.update');
Route::delete('blogs/{id}', [AdminDashboardController::class, 'deleteBlog'])->name('admin.blogs.delete');

Route::get('projects', [AdminDashboardController::class, 'projects'])->name('admin.projects');
Route::delete('projects/{id}', [AdminDashboardController::class, 'deleteProject'])->name('admin.projects.delete');

    
Route::middleware(['auth'])->group(function () {
    
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');

});

Route::middleware(['auth'])->group(function () {
    Route::get('/resources', [ResourceHubController::class, 'index'])->name('resources.index');
    
});
Route::middleware(['auth'])->group(function () {
    Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
    Route::post('/blogs/store', [BlogController::class, 'store'])->name('blogs.store'); 
    
});

Route::get('/dashboard/search', [UserDashboardController::class, 'search'])->name('dashboard.search');

Route::middleware(['auth'])->group(function () {
    Route::post('/checklist/update/{id}', [UserDashboardController::class, 'updateChecklist'])->name('checklist.update');

    Route::post('/checklist/store', [UserDashboardController::class, 'storeChecklist'])->name('checklists.store');

});
// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {

    
    Route::get('/users/search', [UserSearchController::class, 'index'])->name('users.search');
    Route::get('/users/search/result', [UserSearchController::class, 'search'])->name('users.search.result');

});
// Public profile

// Route::get('/profile/public/{user}', [PublicProfileController::class, 'viewPublicProfile'])->name('profile.public');


Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {

    
    Route::get('/users/manage', [UserManagementController::class, 'index'])->name('users.manage');

    
    Route::post('/users/store', [UserManagementController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserManagementController::class, 'destroy'])->name('users.destroy');

});

Route::get('/admin/users/{user}/edit', [UserSearchController::class, 'editUser'])->name('admin.users.edit');
Route::delete('/admin/users/{user}', [UserSearchController::class, 'deleteUser'])->name('admin.users.delete');

Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
    Route::get('/users/download-portfolio', [UserManagementController::class, 'showDownloadForm'])
        ->name('users.download.form');
    Route::post('/users/download-portfolio', [UserManagementController::class, 'downloadPortfolioByName'])
        ->name('users.download.submit');
});




// Contact form 
Route::middleware(['auth'])->group(function () {
    
    Route::get('/contact/user/{user}', [ContactController::class, 'createForUser'])->name('contact.user');

    Route::post('/contact/submit', [ContactController::class, 'store'])->name('contact.submit');
    Route::get('/messages/inbox', [ContactController::class, 'inbox'])->name('messages.inbox');
});

Route::get('/', function () {
    return redirect('/login');
});
// User 2FA routes
Route::get('/2fa', [UserLoginController::class, 'show2FAForm'])->name('2fa.form');
Route::post('/2fa', [UserLoginController::class, 'verify2FA'])->name('2fa.verify');


//admin 2FA routes
Route::get('/admin/2fa', [AdminLoginController::class, 'show2FAForm'])->name('admin.2fa.form');
Route::post('/admin/2fa', [AdminLoginController::class, 'verify2FA'])->name('admin.2fa.verify');


//project_details_click_route
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

Route::get('/profile/{user}', [PublicProfileController::class, 'viewPublicProfile'])
    ->name('profile.public');
//comment route
Route::post('/comment/store', [CommentController::class, 'store'])
    ->name('comment.store');




//edit project and blogs

Route::get('/project/{id}/edit', [ProjectController::class, 'edit'])->name('project.edit');
Route::put('/project/{id}/update', [ProjectController::class, 'update'])->name('project.update');
Route::get('/blog/{id}/edit', [BlogController::class, 'edit'])->name('blog.edit');
Route::post('/blog/{id}/update', [BlogController::class, 'update'])->name('blog.update');


Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');


//admin edit project route

Route::get('/admin/projects/{id}/edit', [AdminDashboardController::class, 'editProject'])->name('admin.projects.edit');

Route::put('/admin/projects/{id}', [AdminDashboardController::class, 'updateProject'])->name('admin.projects.update');



// Route::get('/generate-master-keys', function () {

//     $keys = \App\Helpers\KeyManager::generateKeys();

//     dd($keys);

// });


Route::get('/admin/profile', [AdminDashboardController::class, 'viewProfile'])
    ->name('admin.profile.view');

Route::get('/admin/profile/edit', [AdminDashboardController::class, 'editProfile'])
    ->name('admin.profile.edit');

Route::post('/admin/profile/update', [AdminDashboardController::class, 'updateProfile'])
    ->name('admin.profile.update');