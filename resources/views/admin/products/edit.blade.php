@extends('admin.layout')

@section('title', 'Edit Product')

@section('page_name', 'Products')

@section('content')
<div class="card-custom">
    <div class="card-title-custom">
        <span>Edit Product</span>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary-custom">
            <i class="fa-solid fa-arrow-left me-2"></i>Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert-danger-custom">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="title" class="form-label text-white fw-medium">Product Title</label>
                    <input type="text" class="form-control form-control-custom" id="title" name="title" value="{{ old('title', $product->title) }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label text-white fw-medium">Description</label>
                    <textarea class="form-control form-control-custom" id="description" name="description" rows="5" required>{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="category" class="form-label text-white fw-medium">Category</label>
                    <select class="form-select form-control-custom" id="category" name="category" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->category_name }}" {{ old('category', $product->category) === $category->category_name ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label text-white fw-medium">Stock Quantity</label>
                    <input type="number" class="form-control form-control-custom" id="quantity" name="quantity" value="{{ old('quantity', $product->quantity) }}" min="0" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label text-white fw-medium">Original Price ($)</label>
                    <input type="number" step="0.01" class="form-control form-control-custom" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" required>
                </div>

                <div class="mb-3">
                    <label for="discount_price" class="form-label text-white fw-medium">Discount Price ($) <span class="text-secondary">(Optional)</span></label>
                    <input type="number" step="0.01" class="form-control form-control-custom" id="discount_price" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" min="0">
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label text-white fw-medium">Product Image</label>
                    <input type="file" class="form-control form-control-custom" id="image" name="image" accept="image/*">
                    @if($product->image)
                        <div class="mt-3">
                            <span class="text-secondary d-block mb-2" style="font-size: 0.85rem;">Current Image:</span>
                            @if(file_exists(public_path('products/' . $product->image)))
                                <img src="{{ asset('products/' . $product->image) }}" alt="{{ $product->title }}" class="rounded" style="width: 120px; height: 120px; object-fit: cover; border: 1px solid var(--border);">
                            @else
                                <span class="text-warning">Image file not found on disk</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <button type="submit" class="btn btn-accent">
            <i class="fa-solid fa-floppy-disk me-2"></i>Update Product
        </button>
    </form>
</div>
@endsection
