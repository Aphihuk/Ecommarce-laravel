@extends('admin.layout')

@section('title', 'Manage Orders')

@section('page_name', 'Orders')

@section('content')
<div class="card-custom">
    <div class="card-title-custom">
        <span>Customer Orders</span>
    </div>

    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Customer Name</th>
                    <th>Contact Info</th>
                    <th>Shipping Address</th>
                    <th>Product Title</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                    <th>Payment</th>
                    <th>Delivery</th>
                    <th style="width: 180px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">#{{ $order->id }}</td>
                        <td class="fw-semibold text-white">{{ $order->name }}</td>
                        <td>
                            <div>{{ $order->email }}</div>
                            <div class="text-secondary" style="font-size: 0.85rem;">{{ $order->phone }}</div>
                        </td>
                        <td class="text-secondary text-truncate" style="max-width: 200px;" title="{{ $order->address }}">{{ $order->address }}</td>
                        <td>{{ $order->product_title }}</td>
                        <td>{{ $order->quantity }} pcs</td>
                        <td class="fw-medium text-white">${{ number_format($order->price, 2) }}</td>
                        <td>
                            <span class="badge-success">{{ $order->payment_status }}</span>
                        </td>
                        <td>
                            <span class="{{ $order->delivery_status === 'delivered' ? 'badge-success' : 'badge-pending' }}">
                                {{ ucfirst($order->delivery_status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if($order->delivery_status === 'pending')
                                <form action="{{ route('admin.orders.deliver', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-accent btn-sm" style="font-size: 0.8rem; padding: 6px 12px;">
                                        <i class="fa-solid fa-truck-ramp-box me-1"></i>Mark Delivered
                                    </button>
                                </form>
                            @else
                                <span class="text-success fw-semibold" style="font-size: 0.85rem;">
                                    <i class="fa-solid fa-circle-check me-1"></i>Delivered
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-secondary py-4">No orders placed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
