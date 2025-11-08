<x-header></x-header>
<x-slot:title>{{'Message To User'}}</x-slot:title>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3>Send a Message to User</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('admin.message-user-post')}}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="message">Message:</label>
                            <textarea id="message" name="message" class="form-control" rows="5" placeholder="Enter your message here..."></textarea>
                        </div>
                        <input type="hidden" name="message_id">
                        <button type="submit" class="btn btn-primary btn-block mt-2">Send User</button>
                        <a href="{{route('admin.messages')}}" class="btn btn-dark btn-block mt-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<x-footer></x-footer>
