@if (session()->has('success'))
    <script>
        swal({
            title: "SUCCESS!",
            text: "{{ session('success') }}",
            icon: "success",
            buttons: {
                confirm: {
                    text: "OK",
                    className: "btn btn-success",
                },
            },
        });
    </script>
@endif
@if (session()->has('update'))
    <script>
        swal({
            title: "UPDATED!",
            text: "{{ session('update') }}",
            icon: "info",
            buttons: {
                confirm: {
                    text: "OK",
                    className: "btn btn-info",
                },
            },
        });
    </script>
@endif
@if (session()->has('error'))
    <script>
        swal({
            title: "ERROR!",
            text: "{{ session('error') }}",
            icon: "warning",
            buttons: {
                confirm: {
                    text: "OK",
                    className: "btn btn-warning",
                },
            },
        });
    </script>
@endif

@if (session()->has('delete'))
    <script>
        swal({
            title: "Deleted!",
            text: "{{ session('delete') }}",
            icon: "error",
            buttons: {
                confirm: {
                    text: "OK",
                    className: "btn btn-danger",
                },
            },
        });
    </script>
@endif
@if ($errors->any())
    @foreach ($errors->all() as $error)
        {{-- <div class="alert alert-warning">
            <button data-dismiss="alert" class="close" type="button">×</button>
            <strong><i class="fa fa-clone"></i> {{ $error }} </strong>
        </div> --}}

        <div class="alert alert-warning alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong><i class="fa fa-clone"></i> {{ $errors->first() }}</strong>
        </div>
    @break
@endforeach
@endif
