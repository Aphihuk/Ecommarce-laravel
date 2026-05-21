@extends('admin.layout')

@section('title', 'Products')

@section('page_name', 'Products')

@section('content')
<div class="card-custom">
    <div class="card-title-custom">
        <span>Product List</span>
        <a href="{{ route('admin.products.create') }}" class="btn btn-accent">
            <i class="fa-solid fa-plus me-2"></i>Add Product
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th style="width: 100px;">Image</th>
                    <th>Product Title</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Original Price</th>
                    <th>Discount Price</th>
                    <th style="width: 150px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="fw-semibold">#{{ $product->id }}</td>
                        <td>
                            @if($product->image)
                                @if(file_exists(public_path('products/' . $product->image)))
                                    <img src="{{ asset('products/' . $product->image) }}" alt="{{ $product->title }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover; border: 1px solid var(--border);">
                                @else
                                    <div class="bg-dark rounded d-grid place-items-center text-secondary" style="width: 60px; height: 60px; font-size: 0.8rem; border: 1px solid var(--border);">
                                        No Image
                                    </div>
                                @endif
                            @else
                                <div class="bg-dark rounded d-grid place-items-center text-secondary" style="width: 60px; height: 60px; font-size: 0.8rem; border: 1px solid var(--border);">
                                    No Image
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-white">{{ $product->title }}</div>
                            <div class="text-secondary text-truncate" style="font-size: 0.85rem; max-width: 250px;">{{ $product->description }}</div>
                        </td>
                        <td>
                            <span class="badge bg-secondary" style="font-size: 0.8rem; padding: 6px 10px;">{{ $product->category }}</span>
                        </td>
                        <td class="{{ $product->quantity < 5 ? 'text-danger fw-bold' : '' }}">
                            {{ $product->quantity }} pcs
                        </td>
                        <td class="fw-medium">${{ number_format($product->price, 2) }}</td>
                        <td class="text-success fw-medium">
                            @if($product->discount_price)
                                ${{ number_format($product->discount_price, 2) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="action-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-transparent border-0 p-0 action-icon delete" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">No products found. Click Add Product to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
