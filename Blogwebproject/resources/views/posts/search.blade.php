<x-header>
    <x-slot:title>
        {{ 'search function'}}
    </x-slot:title>
</x-header>

<main>

    <section class="py-5 text-center container">
        <div class="row py-lg-5">
            <form action="{{ url('/search') }}" method="get" class="d-flex mb-4">
                <input name="search" class="form-control me-2" type="search" placeholder="Search" aria-label="Search"
                    value="{{ isset($search) ? $search : '' }}">
                <button class="btn btn-outline-success" type="submit">Search</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>

            </form>
        </div>
    </section>

    <div class="album py-5 bg-light">
        <div class="container">

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                @foreach ($posts as $post)
                    <div class="col">
                        <div class="card shadow-sm">
                            <img src="{{ asset('storage/' . $post->image) }}" alt=""
                                style="width: 500px;height:200px;">
                            <h3>{{ $post->title }}</h3>
                            <div class="card-body">
                                <p class="card-text">{{ $post->content }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <a href="{{ route('posts.show', $post->id) }}"
                                            class="btn btn-sm btn-outline-secondary">View</a>
                                        <a href="{{ route('posts.edit', ['post' => $post->id]) }}"
                                            class="btn btn-sm btn-outline-warning">Edit</a>
                                        <form action="{{ route('posts.destroy', ['post' => $post->id]) }}"
                                            method="post" enctype="multipart/form-data">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Really delete?')">Delete</button>
                                        </form>
                                    </div>
                                    <small class="text-muted">{{ $post->created_at }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

</main>

<x-footer></x-footer>
