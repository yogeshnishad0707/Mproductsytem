@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Purchase Report</h4>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3">
                <h6>Total Vendors</h6>
                <h3>{{ $data['total_vendors'] }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Active Vendors</h6>
                <h3 class="text-success">{{ $data['active_vendors'] }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Blocked Vendors</h6>
                <h3 class="text-danger">{{ $data['blocked_vendors'] }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection
