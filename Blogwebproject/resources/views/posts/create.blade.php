<x-header>

    <x-slot:title>{{'create post'}}</x-slot:title>

</x-header>

<div class="container">
    <h1 class="mt-3">Create post</h1>

    <form class="w-50 h-50 mt-5" action="{{route('posts.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-group">

            <div class="mt-3">
                <input type="text" class="form-control" placeholder="Enter title" name="title">
            </div>
        </div>
        <div class="form-group">

            <div class="mt-3">
                <textarea name="content" cols="5" rows="5" placeholder="enter content" class="form-control"></textarea>
            </div>
        </div>

        <div class="form-group">

            <div class="mt-4">
                <input type="file" class="form-control" name="image">
            </div>
        </div>


                <button type="submit" class="btn btn-warning">Submit</button>
                <a href="{{route('dashboard')}}" class="btn btn-dark">Cancel</a>

    </form>
</div>

<x-footer></x-footer>
