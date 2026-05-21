@extends('admin.layout')

@yield('title', 'Admin Dashboard')

@section('page_name', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat Card 1 -->
    <div class="col-md-3">
        <div class="card-custom h-100 m-0 d-flex flex-column justify-content-between" style="padding: 24px;">
            <div>
                <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Products</span>
                <h2 class="text-white mt-2 mb-0 fw-bold">{{ $products_count }}</h2>
            </div>
            <div class="mt-3 d-flex align-items-center text-primary gap-2" style="font-size: 0.9rem;">
                <i class="fa-solid fa-box"></i>
                <span>In store catalog</span>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="col-md-3">
        <div class="card-custom h-100 m-0 d-flex flex-column justify-content-between" style="padding: 24px;">
            <div>
                <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Categories</span>
                <h2 class="text-white mt-2 mb-0 fw-bold">{{ $categories_count }}</h2>
            </div>
            <div class="mt-3 d-flex align-items-center text-success gap-2" style="font-size: 0.9rem;">
                <i class="fa-solid fa-tags"></i>
                <span>Active categories</span>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="col-md-3">
        <div class="card-custom h-100 m-0 d-flex flex-column justify-content-between" style="padding: 24px;">
            <div>
                <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Orders</span>
                <h2 class="text-white mt-2 mb-0 fw-bold">{{ $orders_count }}</h2>
            </div>
            <div class="mt-3 d-flex align-items-center text-warning gap-2" style="font-size: 0.9rem;">
                <i class="fa-solid fa-receipt"></i>
                <span>Customer purchases</span>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="col-md-3">
        <div class="card-custom h-100 m-0 d-flex flex-column justify-content-between" style="padding: 24px;">
            <div>
                <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Sales</span>
                <h2 class="text-white mt-2 mb-0 fw-bold">${{ number_format($total_sales, 2) }}</h2>
            </div>
            <div class="mt-3 d-flex align-items-center text-info gap-2" style="font-size: 0.9rem;">
                <i class="fa-solid fa-dollar-sign"></i>
                <span>Store revenue</span>
            </div>
        </div>
    </div>
</div>

<div class="card-custom">
    <div class="card-title-custom">
        <span>Recent Orders</span>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-accent" style="font-size: 0.85rem; padding: 6px 16px;">View All</a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                    <th>Payment</th>
                    <th>Delivery</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_orders as $order)
                    <tr>
                        <td class="fw-semibold">#{{ $order->id }}</td>
                        <td>
                            <div>{{ $order->name }}</div>
                            <div class="text-secondary" style="font-size: 0.8rem;">{{ $order->email }}</div>
                        </td>
                        <td>{{ $order->product_title }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>${{ number_format($order->price, 2) }}</td>
                        <td>
                            <span class="badge-success">{{ $order->payment_status }}</span>
                        </td>
                        <td>
                            <span class="{{ $order->delivery_status === 'delivered' ? 'badge-success' : 'badge-pending' }}">
                                {{ ucfirst($order->delivery_status) }}
                            </span>
                        </td>
                        <td class="text-secondary" style="font-size: 0.85rem;">{{ $order->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">No recent orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
