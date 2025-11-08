<x-header></x-header>
<main>

    <div class="row row-cols-3 g-3 mt-2">
        <div class="col">
            <h3>Post id - {{ $post->id }}</h3>
            <div class="card shadow-sm">
                <img src="{{ asset('storage/' . $post->image) }}" alt="" style="width: 500px;height:200px;">

                <h3>{{ $post->title }}</h3>

                <div class="card-body">
                    <p class="card-text">{{ $post->content }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"> {{ $post->created_at }} </small>
                        <a href="{{ route('posts.index') }}"
                            class="d-flex justify-content-end align-items-end mr-4">Cancel</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</main>

<x-footer></x-footer>
