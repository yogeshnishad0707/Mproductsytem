@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4>Buyers</h4>
        {{-- Admin cannot add buyers --}}
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Business Name</th>
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>GST No</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($buyers as $buyer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $buyer->business_name }}</td>
                            <td>{{ $buyer->contact_person }}</td>
                            <td>{{ $buyer->phone ?? '-' }}</td>
                            <td>{{ $buyer->gst_number ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info text-uppercase">
                                    {{ $buyer->buyer_category }}
                                </span>
                            </td>
                            <td>
                                @if($buyer->is_verified)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Blocked</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('buyers.toggle-status', $buyer->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('PATCH')

                                    @if($buyer->is_verified)
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-ban"></i> Block
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Unblock
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                No buyers found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
