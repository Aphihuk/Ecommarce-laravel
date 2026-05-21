@extends('admin.layout')

@section('title', 'Add Category')

@section('page_name', 'Categories')

@section('content')
<div class="card-custom" style="max-width: 600px;">
    <div class="card-title-custom">
        <span>Add New Category</span>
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

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="category_name" class="form-label text-white fw-medium">Category Name</label>
            <input type="text" class="form-control form-control-custom" id="category_name" name="category_name" value="{{ old('category_name') }}" placeholder="e.g. Electronics, Fashion" required>
        </div>

        <button type="submit" class="btn btn-accent">
            <i class="fa-solid fa-floppy-disk me-2"></i>Save Category
        </button>
    </form>
</div>
@endsection
