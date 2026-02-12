@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Sales Report</h4>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3">
                <h6>Total Buyers</h6>
                <h3>{{ $data['total_buyers'] }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Active Buyers</h6>
                <h3 class="text-success">{{ $data['active_buyers'] }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Blocked Buyers</h6>
                <h3 class="text-danger">{{ $data['blocked_buyers'] }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection
