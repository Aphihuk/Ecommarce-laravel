@extends('admin.layout')

@section('title', 'Edit Category')

@section('page_name', 'Categories')

@section('content')
<div class="card-custom" style="max-width: 600px;">
    <div class="card-title-custom">
        <span>Edit Category</span>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary-custom">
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

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="category_name" class="form-label text-white fw-medium">Category Name</label>
            <input type="text" class="form-control form-control-custom" id="category_name" name="category_name" value="{{ old('category_name', $category->category_name) }}" required>
        </div>

        <button type="submit" class="btn btn-accent">
            <i class="fa-solid fa-floppy-disk me-2"></i>Update Category
        </button>
    </form>
</div>
@endsection
