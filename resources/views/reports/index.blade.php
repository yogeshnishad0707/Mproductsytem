@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Reports</h4>

    <div class="row">

        <div class="col-md-4">
            <a href="{{ route('reports.sales') }}" class="card p-4 text-center">
                <i class="fas fa-chart-line fa-2x mb-2"></i>
                <h6>Sales Report</h6>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('reports.purchase') }}" class="card p-4 text-center">
                <i class="fas fa-file-invoice-dollar fa-2x mb-2"></i>
                <h6>Purchase Report</h6>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('reports.stock') }}" class="card p-4 text-center">
                <i class="fas fa-warehouse fa-2x mb-2"></i>
                <h6>Stock Report</h6>
            </a>
        </div>

    </div>
</div>
@endsection
