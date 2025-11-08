<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::query()->paginate(6);
        return view('posts.index')->with(['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create')->with('success', 'You created successful');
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
            'image' => $path ?? null
        ]);
        $post->save();

        return redirect()->route('posts.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {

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
        if ($request->hasFile('image'   )) {

            if (isset($post->image)) {
                Storage::delete($post->image);
            }

            $path = $request->file('image')->store('post-photos', 'public');
        }


        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $path ?? $post->image
        ]);


        return redirect()->route('posts.index', ['post' => $post]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index');
    }
}
