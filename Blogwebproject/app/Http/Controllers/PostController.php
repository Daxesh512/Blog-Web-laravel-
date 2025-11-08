<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::paginate(6);
        return view('posts.index')->with(['posts' => $posts]);
    }

    public function search(Request $request)
    {
        $search_text = $_GET['search'];
        $posts = Post::where('title', 'LIKE', '%' . $search_text . '%')->orWhere('content', 'LIKE', '%' . $search_text . '%')->get();


        return view('posts.search', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('post-photos', 'public');
        }
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $path ?? null,
            'slug' => Str::slug($request->title),
        ]);
        $post->save();

        return redirect()->route('dashboard')->with('flash_created', 'You created successful');

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post, $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('posts.view')->with(['post' => $post]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit')->with(['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        if ($request->hasFile('image')) {

            if (isset($post->image)) {
                Storage::delete($post->image);
            }

            $path = $request->file('image')->store('post-photos', 'public');
        }


        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $path ?? $post->image,
            'slug' => Str::slug($request->title),
        ]);


        return redirect()->route('dashboard', ['post' => $post])->with('flash_update', 'You created successful');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::find($id);
        $post->delete();

        return redirect()->route('dashboard')->with('flash_Delete', 'You created successful');
    }
}
