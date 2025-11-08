<x-header>
    <x-slot:title>
        {{ 'admin-dashboard' }}
    </x-slot:title>
</x-header>

<div class="d-flex vh-100">
    <div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white" style="width: 250px;">
        <a href="{{route('dashboard')}}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4">Admin Panel</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}" class="nav-link text-white">
                    Users
                </a>
            </li>
            <li>
                <a href="{{route('admin.posts')}}" class="nav-link text-white">
                    Posts
                </a>
            </li>
            <li>
                <a href="{{route('admin.messages')}}" class="nav-link text-white">
                    Messages
                </a>
            </li>
            <li>
                <a href="{{route('admin.comments')}}" class="nav-link text-white">
                    Comments
                </a>
            </li>

        </ul>
        <hr>

        <form action="{{ route('admin.logout') }}" method="post">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger sm">Logout</button>
        </form>
    </div>



    <div class="p-3 w-100">
        <div class="container mt-5">
            <div class="mt-4">
                <h2>Post List - {{ $posts->count() }}</h2>
                <table class="table table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>image</th>
                            <th>Content</th>
                            <th>Action</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>
                                <td>{{ $post->title }}</td>
                                <td><img src="{{ asset('storage/' . $post->image) }}" alt=""
                                        style="width: 100px;height:50px;"></td>
                                <td>{{ $post->content }}</td>
                                <td>
                                    <form action="{{ route('admin.post.delete', $post->id) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger sm"
                                            onclick="return confirm('do you really user delete?')">delete</button>
                                    </form>
                                </td>
                                <td>{{ $post->created_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $posts->links() }}
            </div>
        </div>
    </div>

</div>


<x-footer></x-footer>
