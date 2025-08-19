@extends('admin.master')
@section('title', 'Edit Product - ' . $product->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Product: {{ $product->name }}</h1>
        <div>
            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-info">View Product</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                         

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Pricing</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Base Price ($)</label>
                                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                       id="price" name="price" value="{{ old('price', $product->price) }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="new_price" class="form-label">Sale Price ($)</label>
                                <input type="number" step="0.01" class="form-control @error('new_price') is-invalid @enderror" 
                                       id="new_price" name="new_price" value="{{ old('new_price', $product->new_price) }}">
                                @error('new_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="barcode" class="form-label">Barcode</label>
                            <input type="text" disabled class="form-control @error('barcode') is-invalid @enderror" 
                                   id="barcode" name="barcode" value="{{ old('barcode', $product->barcode) }}">
                            @error('barcode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Product Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                            value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active Product</label>
                        </div>
                        
                        <div class="mb-3 form-check form-switch">
                            <input type="hidden" name="is_featured" value="0">
                             <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                                   value="1"{{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured Product</label>
                        </div>

                        <div class="mb-3 form-check form-switch">
                            <input type="hidden" name="best_seller" value="0">
                            <input class="form-check-input" type="checkbox" id="best_seller" name="best_seller" 
                                   value="1" {{ old('best_seller', $product->best_seller) ? 'checked' : '' }}>
                            <label class="form-check-label" for="best_seller">Best Seller</label>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Product Image</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded mb-2" id="imagePreview">
                            @else
                                <img src="https://via.placeholder.com/300" class="img-fluid rounded mb-2" id="imagePreview">
                            @endif
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Gallery Images</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            @if($product->gallery )
                                <div class="row mb-3">
                                    @foreach(json_decode($product->gallery) as $index => $image)
                                        <div class="col-4 mb-2 position-relative">
                                            <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail">
                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                                    onclick="removeGalleryImage({{ $index }})">×</button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <input type="file" class="form-control @error('gallery.*') is-invalid @enderror" 
                                   id="gallery" name="gallery[]" multiple accept="image/*">
                            @error('gallery.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <input type="hidden" name="removed_gallery_images" id="removedGalleryImages">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Categories & Attributes</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="gender_id" class="form-label">Gender</label>
                        <select class="form-select @error('gender_id') is-invalid @enderror" id="gender_id" name="gender_id" required>
                            <option value="">Select Gender</option>
                            @foreach($genders as $gender)
                                <option value="{{ $gender->id }}" {{ old('gender_id', $product->gender_id) == $gender->id ? 'selected' : '' }}>
                                    {{ $gender->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('gender_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="season_id" class="form-label">Season</label>
                        <select class="form-select @error('season_id') is-invalid @enderror" id="season_id" name="season_id" required>
                            <option value="">Select Season</option>
                            @foreach($seasons as $season)
                                <option value="{{ $season->id }}" {{ old('season_id', $product->season_id) == $season->id ? 'selected' : '' }}>
                                    {{ $season->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('season_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="age_group_id" class="form-label">Age Group</label>
                        <select class="form-select @error('age_group_id') is-invalid @enderror" id="age_group_id" name="age_group_id" required>
                            <option value="">Select Age Group</option>
                            @foreach($ageGroups as $ageGroup)
                                <option value="{{ $ageGroup->id }}" {{ old('age_group_id', $product->age_group_id) == $ageGroup->id ? 'selected' : '' }}>
                                    {{ $ageGroup->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('age_group_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary">Update Product</button>
            <button type="reset" class="btn btn-outline-secondary">Reset</button>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeGalleryImage(index) {
            const removedInput = document.getElementById('removedGalleryImages');
            let removed = removedInput.value ? JSON.parse(removedInput.value) : [];
            removed.push(index);
            removedInput.value = JSON.stringify(removed);
            
            // Hide the image visually
            event.target.closest('.position-relative').style.display = 'none';
        }


     
     
    </script>
@endsection