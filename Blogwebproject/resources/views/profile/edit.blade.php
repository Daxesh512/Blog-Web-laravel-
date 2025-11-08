<x-header>
    <x-slot:title>{{ 'Profile User' }}</x-slot:title>
</x-header>
{{-- <a class="btn btn-primary" href="https://t.me/abdurakhmonov049"
onclick="return confirm('To the Telegram account want enter')">Follow</a>
<a class="btn btn-outline-primary"
href="{{ route('profile.message', ['user_id' => Auth::user()->id]) }}">Message</a> --}}




<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="d-flex justify-content-center">
                        <img src="https://via.placeholder.com/200" class="rounded-circle mb-3" alt="User Avatar"
                            style="width: 200px; height: 200px;">
                    </div>
                    <h3 class="card-title">admin</h3>
                    <h5 class="card-subtitle mb-2 text-muted">{{ Auth::user()->email }}</h5>
                    <p class="card-text">{{ Auth::user()->created_at }}</p>
                    <a class="btn btn-primary sm" href="https://t.me/abdurakhmonov049"
                        onclick="return confirm('To the Telegram account want enter')">Follow</a>
                    <a class="btn btn-outline-primary"
                        href="{{ route('profile.message', ['user_id' => Auth::user()->id]) }}">Message</a>


                    <a href="#" class="btn btn-info btn-lg btn-block mb-2">Update</a>
                </div>

            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Messages {{ $messages->count() }}</h5>
                    @foreach ($messages as $message)
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">||| {{ $message->user->name }} ||| {{ $message->message }}
                        </li>
                    </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>


<x-footer></x-footer>
