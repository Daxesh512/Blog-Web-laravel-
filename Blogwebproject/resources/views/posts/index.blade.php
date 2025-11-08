<x-header>
    <x-slot:title>
        {{ 'allpost'}}
    </x-slot:title>
</x-header>
<main>

    <div class="row row-cols-md-3 g-3 mt-2">
        @foreach ($posts as $post)
            <div class="col">
                <div class="card shadow-sm">
                    <img src="{{ asset('storage/' . $post->image) }}"  alt="" style="width: 500px;height:200px;">

                    <h3>{{ $post->title }}</h3>

                    <div class="card-body">
                        <p class="card-text">{{ $post->content }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <a href="{{ route('posts.show', $post->id) }}"
                                    class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('posts.edit', ['post' => $post->id]) }}"
                                    class="btn btn-sm btn-outline-warning">Edit</a>

                                <form action="{{ route('posts.destroy', ['post' => $post->id]) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Really delete?')">Delete</button>
                                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>

                                </form>
                            </div>
                            <small class="text-muted"> {{ $post->created_at }} </small>
                        </div>
                    </div>
                </div>
            </div>


            @endforeach

        </div>
        {{$posts->links()}}

</main>

<x-footer></x-footer>
