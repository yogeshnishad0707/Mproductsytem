@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Add Buyer</h4>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('buyers.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Buyer Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <button class="btn btn-success">Save</button>
                <a href="{{ route('buyers.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
