@extends('layouts.default')

@section('title', 'Order Details')

@section('content')
   <div id="ajax-alert" class="alert d-none" role="alert"></div>

    <div class="container mt-5">
        <h2 class="mb-4">Order Details - {{ $order['name'] ?? 'N/A' }}</h2>

        <div class="card mb-4">
            <div class="card-header">Customer Info</div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order['customer']['firstName'] ?? 'N/A'}}
                    {{ $order['customer']['lastName'] ?? 'N/A'}}
                </p>
                <p><strong>Email:</strong> {{ $order['customer']['email'] ?? 'N/A'}}</p>
                @php
                    $status = $order['displayFulfillmentStatus'] ?? 'N/A';
                    $badgeClass = match ($status) {
                        'FULFILLED' => 'bg-success',
                        'UNFULFILLED' => 'bg-danger',
                        'PARTIALLY_FULFILLED' => 'bg-warning text-dark',
                        default => 'bg-secondary'
                    };
                @endphp

                <p><strong>Status:</strong> <span id="status-badge-{{ $orderId }}">
    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
</span>
</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Order Summary</div>
            <div class="card-body">
                <p><strong>Order ID:</strong> {{ $order['id'] }}</p>
                <p><strong>Created At:</strong> {{ \Carbon\Carbon::parse($order['createdAt'])->format('d M Y, h:i A') }}</p>
                <p><strong>Fulfillment Status:</strong> {{ $order['displayFulfillmentStatus'] }}</p>
                <p><strong>Total:</strong> {{ $order['totalPriceSet']['shopMoney']['amount'] }}
                    {{ $order['totalPriceSet']['shopMoney']['currencyCode'] }}
                </p>

            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Line Items</div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach ($order['fulfillmentOrders']['edges'] as $fo)
                        @php
                            $fulfillmentOrderId = $fo['node']['id'];
                        @endphp
                        @foreach ($fo['node']['lineItems']['edges'] as $lineItemEdge)
                            @php
                                $lineItemNode = $lineItemEdge['node'];
                                $item = $lineItemNode['lineItem'];
                                $remainingQty = $lineItemNode['remainingQuantity'];
                            @endphp
                            <li class="list-group-item">
                                <strong>{{ $item['title'] }}</strong><br>
                                Quantity: {{ $lineItemNode['totalQuantity'] }}<br>
                                Remaining: {{ $remainingQty }}<br>

                                @if ($remainingQty > 0)
                                    <form class="fulfill-form"
                                        action="{{ route('yoode.fulfillLineItem', ['id' => str_replace('gid://shopify/Order/', '', $order['id'])]) }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" name="fulfillment_order_id" value="{{ $fulfillmentOrderId }}">
                                        <input type="hidden" name="line_item_id" value="{{ $lineItemNode['id'] }}">
                                        <input type="hidden" name="quantity" value="{{ $remainingQty }}">
                                        <button type="submit" class="btn btn-sm btn-warning">Fulfill</button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-success" disabled>Fulfilled</button>
                                @endif
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
@endsection