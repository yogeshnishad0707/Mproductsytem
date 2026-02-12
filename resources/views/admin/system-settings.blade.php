@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">System Settings</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Application Name</label>
                    <input type="text" name="app_name"
                           class="form-control"
                           value="{{ config('app.name') }}">
                </div>

                <div class="mb-3">
                    <label>Admin Email</label>
                    <input type="email" name="admin_email"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Default Currency</label>
                    <input type="text" name="currency"
                           class="form-control"
                           value="INR">
                </div>

                <button class="btn btn-success">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
