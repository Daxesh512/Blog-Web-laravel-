<x-header>
    <x-slot:title>{{'user-dashboard'}}</x-slot:title>
</x-header>

<main>

    <section class="py-5 text-center container">
        <div class="row py-lg-5">
            <form action="{{ url('/search') }}" method="get" class="d-flex mb-4">
                <input name="search" class="form-control me-2" type="search" placeholder="Search" aria-label="Search"
                    value="{{ isset($search) ? $search : '' }}">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>

            <div class="col-lg-6 col-md-8 mx-auto">
                <h1 class="fw-light">{{ Auth::user()->name }}</h1>
                <a href="{{ route('profile.edit') }}" class="btn btn-warning sm mt-2" style="display: inline">Profile</a>

                <p class="lead text-muted">Welcome to website there is blogs </p>
                <a href="{{ route('posts.create') }}" class="btn btn-primary my-2">Create post</a>
                <form action="{{ route('logout') }}" method="post" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger sm">Logout</button>
                </form>
                <x-alert></x-alert>

            </div>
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
                            <a href="{{ route('posts.show', $post->slug) }}"
                                class="text-decoration-none ml-3">{{ $post->title }}</a>
                            <div class="card-body">
                                <p class="card-text">{{ $post->content }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <a href="{{ route('posts.show', $post->slug) }}"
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
