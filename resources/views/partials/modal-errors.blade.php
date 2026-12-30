@if($errors->any())
    <div class="col-12 w-100">
        <div class="alert alert-danger py-2 px-3 small mb-2" role="alert">
            <strong><i class="bi bi-exclamation-triangle-fill me-1"></i>Please fix the following:</strong>
            <ul class="mb-0 ps-3 mt-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
