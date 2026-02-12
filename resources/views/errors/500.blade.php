@extends('layouts.auth')

@section('title', 'Server Error')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <div class="error-code mb-4">
                        <h1 class="display-1 text-danger">500</h1>
                    </div>

                    <h3 class="mb-4">Internal Server Error</h3>

                    <p class="text-muted mb-4">
                        Something went wrong on our servers. We're working to fix the issue.
                        Please try again later.
                    </p>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Go Back
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>Go to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
