<x-header>
    <x-slot:title>{{'edit post'}}</x-slot:title>
</x-header>

<div class="container">
    <h1 class="mt-3">Edit post</h1>

    <form class="w-50 h-50 mt-5" action="{{ route('posts.update', ['post' => $post->id]) }}" method="post"
        enctype="multipart/form-data">
        @method('PUT')
        @csrf
        <div class="form-group">

            <div class="mt-3">
                <input type="text" class="form-control" placeholder="Enter title" name="title"
                    value="{{ $post->title }}">
            </div>
            <input type="hidden" name="slug" value="{{ $post->slug }}">
        </div>
        <div class="form-group">

            <div class="mt-3">
                <textarea name="content" cols="5" rows="5" placeholder="enter content" class="form-control">
                    {{ $post->content }}
                </textarea>
            </div>
        </div>
        <div class="form-group">

            <div class="mt-4">
                <input type="file" class="form-control" name="image"
                    value="{{ asset('storage/' . $post->image) }}">
            </div>
        </div>


        <button type="submit" class="btn btn-warning">Submit</button>
        <a href="{{ route('dashboard') }}" class="btn btn-dark">Cancel</a>

    </form>
</div>

<x-footer></x-footer>
