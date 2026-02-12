@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h4>Vendors</h4>
        {{-- Admin cannot add vendors --}}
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
                        <th>GST No</th>
                        <th>Category</th>
                        <th>Avg. Monthly Sales</th>
                        <th>Status</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($vendors as $vendor)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $vendor->business_name ?: '—' }}
                            </td>

                            <td>
                                {{ $vendor->contact_person ?: '—' }}
                            </td>

                            <td>
                                {{ $vendor->gst_number ?: '—' }}
                            </td>

                            <td>
                                <span class="badge bg-info text-uppercase">
                                    {{ $vendor->vendor_category }}
                                </span>
                            </td>

                            <td>
                                ₹ {{ number_format($vendor->average_monthly_sales, 2) }}
                            </td>

                            <td>
                                @if($vendor->is_verified)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Blocked</span>
                                @endif
                            </td>

                            <td>
                                <form action="{{ route('vendors.toggle-status', $vendor->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to change vendor status?')">
                                    @csrf
                                    @method('PATCH')

                                    @if($vendor->is_verified)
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
                                No vendors found
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection
