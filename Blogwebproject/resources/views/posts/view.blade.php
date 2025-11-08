<x-header>
    <x-slot:title>{{'view post'}}</x-slot:title>
</x-header>
<main>


    <div class="container mt-5">
        <div class="row">
            <!-- Post Section -->
            <div class="col-md-8">
                <div class="card mb-3">
                    <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="Post Image"
                        style="width: 740px;height:220px;">
                    <div class="card-body">
                        <h5 class="card-title">Post id - {{ $post->id }}</h5>
                        <h6 class="card-title">{{ $post->title }}</h6>
                        <p class="card-text">{{ $post->content }}</p>
                        <p class="card-text"><small class="text-muted">{{ $post->created_at }}</small></p>
                    </div>
                </div>
            </div>

            <!-- Comment Section -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Comments {{ $post->comments()->count() }}</h5>
                        @foreach ($post->comments as $comment)
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">||| {{ $comment->user->name }} ||| {{ $comment->content }}
                                </li>
                            </ul>
                        @endforeach
                        <form action="{{ route('comments.store') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="comment" class="form-label">Add a comment</label>
                                <textarea class="form-control" name="content" rows="3"></textarea>
                            </div>
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<x-footer></x-footer>
