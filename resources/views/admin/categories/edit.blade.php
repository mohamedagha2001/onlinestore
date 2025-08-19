@extends('admin.master')

@section('content')
<div class="container">
    <h1>Edit Category</h1>
    
    <form action="{{ route('admin.categories.update', ['category' => $category]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>
      
        <div class="mb-3">
            <label for="image" class="form-label">Category Image</label>
            <input class="form-control" type="file" id="image" name="image">
            
            @if($category->image)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$category->image) }}" width="100" class="img-thumbnail">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image">
                    <label class="form-check-label" for="remove_image">Remove current image</label>
                </div>
            </div>
            @endif
        </div>
        
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection