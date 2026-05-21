@extends('admin.layout')

@section('title', 'Categories')

@section('page_name', 'Categories')

@section('content')
<div class="card-custom">
    <div class="card-title-custom">
        <span>Category List</span>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-accent">
            <i class="fa-solid fa-plus me-2"></i>Add Category
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Category Name</th>
                    <th>Created At</th>
                    <th style="width: 150px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="fw-semibold">#{{ $category->id }}</td>
                        <td class="fw-semibold text-white">{{ $category->category_name }}</td>
                        <td class="text-secondary">{{ $category->created_at->format('M d, Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="action-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                        <td colspan="4" class="text-center text-secondary py-4">No categories found. Click Add Category to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
