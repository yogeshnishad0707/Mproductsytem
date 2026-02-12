@extends('layouts.app')

@section('title', 'Order Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h3>Order Management</h3>
        <a href="{{ route('orders.export', request()->query()) }}"
           class="btn btn-success">
            Export
        </a>
    </div>

    {{-- FILTER CARD --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}">
                <div class="row">

                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">All</option>
                            @foreach(['draft','placed','confirmed','processing','dispatched','delivered','cancelled'] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Payment Status</label>
                        <select name="payment_status" class="form-control form-control-sm">
                            <option value="">All</option>
                            @foreach(['pending','paid','partially_paid','cancelled','refunded'] as $pay)
                                <option value="{{ $pay }}"
                                    {{ request('payment_status') == $pay ? 'selected' : '' }}>
                                    {{ ucfirst($pay) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" name="from_date"
                               value="{{ request('from_date') }}"
                               class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" name="to_date"
                               value="{{ request('to_date') }}"
                               class="form-control form-control-sm">
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Apply Filters
                    </button>

                    <a href="{{ route('orders.index') }}"
                       class="btn btn-secondary btn-sm">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ORDERS TABLE --}}
    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table">
                    <tr>
                        <th>Order #</th>
                        <th>Buyer</th>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <strong>{{ $order->order_number }}</strong><br>
                                <small>{{ $order->created_at->format('d M Y') }}</small>
                            </td>

                            <td>
                                {{ $order->buyer->business_name ?? 'N/A' }}<br>
                                <small>{{ $order->buyer->user->name ?? '' }}</small>
                            </td>

                            <td>
                                {{ $order->vendor->business_name ?? 'N/A' }}<br>
                                <small>{{ $order->vendor->user->name ?? '' }}</small>
                            </td>

                            <td>₹{{ number_format($order->final_amount,2) }}</td>

                            <td>
                                <span class="badge bg-info">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-warning">
                                    {{ ucfirst($order->payment_status ?? 'pending') }}
                                </span>
                            </td>

                            <td>
                                {{ $order->expected_delivery_date }}
                            </td>

                            <td>
                                <a href="{{ route('orders.show',$order->id) }}"
                                   class="btn btn-sm btn-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                No orders found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
