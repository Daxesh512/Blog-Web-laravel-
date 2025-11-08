<x-header></x-header>
<x-slot:title>{{'Message To Admin'}}</x-slot:title>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3>Send a Message to Admin</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('admin.message.send')}}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="message">Message:</label>
                            <textarea id="message" name="message" class="form-control" rows="5" placeholder="Enter your message here..."></textarea>
                            <input type="hidden" name="user_id">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block mt-2">Send Admin</button>
                        <a href="{{route('admin.message.send')}}" class="btn btn-dark btn-block mt-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<x-footer></x-footer>
