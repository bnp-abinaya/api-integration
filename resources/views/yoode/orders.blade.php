@extends('layouts.default')

@section('title', 'Order')
@section('metaDescription', '')
@section('metaKeyWord', '')

@section('content')
<div class="container mt-4">
    <h1 class="h3 mb-4 fw-bold">Shopify Orders</h1>

    @if(count($orders) > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Order ID</th>
                        <th scope="col">Order Name</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Email</th>
                        <th scope="col">Status</th>
                        <th scope="col">Created At</th>
                        <th scope="col">View</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order['node']['id'] }}</td>
                            <td>{{ $order['node']['name'] }}</td>
                            <td>
                                {{ $order['node']['customer']['firstName'] ?? '' }}
                                {{ $order['node']['customer']['lastName'] ?? '' }}
                            </td>
                            <td>{{ $order['node']['customer']['email'] ?? 'N/A' }}</td>
                            <td id="yoode-dev-status">
                                @php
                                    $status = $order['node']['displayFulfillmentStatus'] ?? 'UNFULFILLED'; // Example source

                                    $statusClassMap = [
                                        'FULFILLED' => 'bg-success',
                                        'UNFULFILLED' => 'bg-danger',
                                        'PARTIALLY_FULFILLED' => 'bg-warning text-dark',
                                    ];

                                    $badgeClass = $statusClassMap[$status] ?? 'bg-secondary'; // Default class if status not found
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ $status }}
                                </span>


                               
                            </td>
                            <td>{{ \Carbon\Carbon::parse($order['node']['createdAt'])->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('yoode.orderDetails', ['id' => str_replace('gid://shopify/Order/', '', $order['node']['id'] ?? '')]) }}"
                                   class="btn btn-sm btn-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">No orders found.</div>
    @endif
</div>
@endsection
