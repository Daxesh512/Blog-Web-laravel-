<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Message;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{


    public function dashboard()
    {
        // Misol ma'lumotlar
        $salesData = [12, 19, 3, 5, 2, 3, 7];
        $revenueData = [15, 10, 5, 2, 20, 30, 45];
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July'];

        return view('admin.index', compact('salesData', 'revenueData', 'months'));
    }

    public function users()
    {
        $users = User::paginate(4);
        return view('admin.admin-users')->with(['users' => $users]);
    }
    public function posts()
    {
        $posts = Post::paginate(3);
        return view('admin.admin-posts')->with(['posts' => $posts]);
    }
    public function messages()
    {
        $messages = Message::paginate(5);
        return view('admin.admin-message')->with(['messages' => $messages]);
    }
    public function comments()
    {
        $comments = Comment::paginate(4);
        return view('admin.admin-comments')->with(['comments' => $comments]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users');

    }
    public function post_destroy($post_id)
    {
        $post = Post::findOrFail($post_id);
        $post->delete();
        return redirect()->route('admin.posts');
    }
    public function message_delete($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();
        return redirect()->route('admin.message.delete');
    }
    public function comment_delete($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();
        return redirect()->route('admin.comments');
    }
}
