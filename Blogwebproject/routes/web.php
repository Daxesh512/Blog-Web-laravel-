<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;






Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::prefix('/')->group(function () {

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard', function () {
            $posts = Post::orderBy('id', 'desc')->get();

            return view('dashboard', ['posts' => $posts]);
        })->name('dashboard');

        Route::get('posts', [PostController::class, 'index'])->name('posts.index');
        Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('posts', [PostController::class, 'store'])->name('posts.store');
        Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');
        Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('posts/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
        Route::get('profile/message/{user_id}', [ProfileController::class, 'message_to_admin'])->name('profile.message');
Route::get('/search', [PostController::class, 'search']);


        Route::resources([
            'comments' => CommentController::class
        ]);
        Route::post('profile', [ProfileController::class, 'send_message'])->name('admin.message.send');

    });

});



Route::prefix('/diyor')->group(function () {
    Route::get('admin/login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('admin/login', [AuthController::class, 'authenticate'])->name('admin.authenticate');
    Route::group(['middleware' => ['admin']], function () {
        Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('admin/posts', [AdminController::class, 'posts'])->name('admin.posts');
        Route::delete('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('admin/messages', [AdminController::class, 'messages'])->name('admin.messages');
        Route::get('admin/comments', [AdminController::class, 'comments'])->name('admin.comments');
        Route::get('admin/message/{id}', [AdminMessageController::class, 'admin_send'])->name('admin.message-user');
        Route::post('admin/message', [AdminMessageController::class, 'admin_send_post'])->name('admin.message-user-post');
        Route::delete('admin/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
        Route::delete('admin/post/{id}', [AdminController::class, 'post_destroy'])->name('admin.post.delete');
        Route::delete('admin/message/{id}', [AdminController::class, 'message_delete'])->name('admin.message.delete');
        Route::delete('admin/comment/{id}', [AdminController::class, 'comment_delete'])->name('admin.comment.delete');

    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
