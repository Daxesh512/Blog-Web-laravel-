@if (Session::has('flash_created'))
    <div class="alert alert-info">
        {{ Session::get('flash_created') }}
    </div>
@endif
@if (Session::has('flash_update'))
    <div class="alert alert-success">
        {{ Session::get('flash_update') }}
    </div>
@endif

@if (Session::has('flash_delete'))
    <div class="alert alert-danger">
        {{ Session::get('flash_delete') }}
    </div>
@endif
