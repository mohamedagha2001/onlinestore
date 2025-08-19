@extends('admin.master')
@section('title', $product->name)

@section('style')

    <style>
        .product-detail-item {
            margin-bottom: 1rem;
        }

        .product-detail-item h6 {
            color: #6e707e;
            font-size: 0.85rem;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .product-detail-item p {
            font-size: 1rem;
            margin-bottom: 0;
        }

        .color-swatch {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 1px solid #ddd;
        }

        .card-header {
            background-color: #f8f9fc !important;
        }

        /* Gallery Slider Styles */
        .gallery-slider {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            padding: 10px 0;
            scrollbar-width: thin;
            scrollbar-color: #ddd #f8f9fc;
        }

        .gallery-slider::-webkit-scrollbar {
            height: 6px;
        }

        .gallery-slider::-webkit-scrollbar-track {
            background: #f8f9fc;
        }

        .gallery-slider::-webkit-scrollbar-thumb {
            background-color: #ddd;
            border-radius: 6px;
        }

        .gallery-slide {
            flex: 0 0 auto;
        }

        .active-thumb {
            border: 3px solid #4e73df !important;
        }

        /* Lightbox Styles */
        .lightbox-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            text-align: center;
        }

        .lightbox-content {
            margin: auto;
            display: block;
            max-height: 90vh;
            max-width: 90vw;
            margin-top: 5vh;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">{{ $product->name }}</h1>
            <div>
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-edit"></i>
                    </span>
                    <span class="text">Edit</span>
                </a>
                <a href="{{ route('admin.products.variants.index', $product) }}"
                    class="btn btn-secondary btn-icon-split ml-2">
                    <span class="icon text-white-50">
                        <i class="fas fa-list-ul"></i>
                    </span>
                    <span class="text">Manage Variants</span>
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-6">
                <!-- Main Product Card -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Product Details</h6>
                        <div>
                            <span class="btn btn-{{ $product->is_active ? 'success' : 'danger' }} mr-2">
                                {{ $product->is_active   ? 'Active' : 'Not Active' }}
                            </span>
                            @if($product->is_featured)
                                <span class="btn btn-primary mr-2">Featured</span>
                            @endif
                            @if($product->best_seller)
                                <span class="btn btn-warning">Best Seller</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Main Product Image with Gallery Slider -->
                        <div class="product-image-container mb-4">
                            @if($product->image)
                                <div class="main-product-image text-center mb-3">
                                    <img id="mainProductImage" src="{{ asset('storage/' . $product->image) }}"
                                        class="img-fluid rounded shadow-lg" alt="{{ $product->name }}"
                                        style="max-height: 400px; width: auto; cursor: zoom-in;"
                                        onclick="openLightbox('{{ asset('storage/' . $product->image) }}')">
                                </div>
                            @endif

                            @if($product->gallery)
                                <div class="gallery-slider-container">
                                    <h6 class="text-center mb-3">Gallery Images</h6>
                                    <div class="gallery-slider">
                                        @foreach(json_decode($product->gallery) as $image)
                                            <div class="gallery-slide">
                                                <img src="{{ asset('storage/' . $image) }}"
                                                    class="img-thumbnail {{ $loop->first ? 'active-thumb' : '' }}"
                                                    alt="Gallery Image" style="height: 100px; width: auto; cursor: pointer;"
                                                    onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="row">
                            <div class="product-detail-item mt-3">
                                <h6>Description</h6>
                                <div class="border rounded p-3 bg-light">
                                    {!! nl2br(e($product->description)) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="product-detail-item">
                                    <h6>Base Price</h6>
                                    <p>${{ number_format($product->price, 2) }}</p>
                                </div>

                                <div class="product-detail-item">
                                    <h6>Sale Price</h6>
                                    @if ($product->new_price)
                                        <p class=" text-danger font-weight-bold">
                                            {{ $product->new_price ? '$' . number_format($product->new_price, 2) : 'N/A' }}
                                        </p>
                                    @endif
                                </div>

                                <div class="product-detail-item">
                                    <h6>Barcode</h6>
                                    <p>{{ $product->barcode ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                @if ($product->category)
                                    <div class="product-detail-item">
                                        <h6>Category</h6>
                                        <p>{{ $product->category->name }}</p>
                                    </div>
                                @endif

                                <div class="product-detail-item">
                                    <h6>Season</h6>
                                    <p>{{ $product->season->name }}</p>
                                </div>

                                <div class="product-detail-item">
                                    <h6>Age Group</h6>
                                    <p>{{ $product->ageGroup->name }}</p>
                                </div>

                                <div class="product-detail-item">
                                    <h6>Gender</h6>
                                    <p>{{ $product->gender->name }}</p>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-6">
                <!-- Variants Card -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Product Variants</h6>
                        <span class="badge badge-primary">
                            {{ $product->variants->count() }} Variants
                        </span>
                    </div>
                    <div class="card-body">
                        @if($product->variants->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Color</th>
                                            <th>Size</th>
                                            <th>Stock</th>
                                            <th>SKU</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($product->variants as $variant)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div style="background-color: {{ $variant->hex_code }}"></div>
                                                        <span class="input-group-text hex-display"
                                                            style="background-color: {{ $variant->hex_code }}">{{ $variant->hex_code }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ $variant->size }}</td>
                                                <td class="{{ $variant->stock <= 5 ? 'text-danger font-weight-bold' : '' }}">
                                                    {{ $variant->stock }}
                                                </td>
                                                <td><code>{{ $variant->sku }}</code></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-box-open fa-3x text-gray-400 mb-3"></i>
                                <p class="text-muted">No variants available for this product</p>
                                <a href="{{ route('admin.products.variants.create', $product) }}" class="btn btn-primary">
                                    <i class="fas fa-plus mr-2"></i>Add Variant
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div id="imageLightbox" class="lightbox-modal" onclick="closeLightbox()">
        <span class="close-btn" onclick="closeLightbox(event)">&times;</span>
        <img class="lightbox-content" id="lightboxImage">
    </div>


@endsection

@section('scripts')

    <script>
        // Change main image when gallery thumbnail is clicked
        function changeMainImage(src, element) {
            document.getElementById('mainProductImage').src = src;

            // Remove active class from all thumbnails
            document.querySelectorAll('.img-thumbnail').forEach(thumb => {
                thumb.classList.remove('active-thumb');
            });

            // Add active class to clicked thumbnail
            element.classList.add('active-thumb');
        }

        // Lightbox functionality
        function openLightbox(src) {
            const lightbox = document.getElementById('imageLightbox');
            const lightboxImg = document.getElementById('lightboxImage');
            lightboxImg.src = src;
            lightbox.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(event) {
            if (event) event.stopPropagation();
            document.getElementById('imageLightbox').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close lightbox when clicking outside the image
        document.getElementById('imageLightbox').addEventListener('click', function (e) {
            if (e.target !== document.getElementById('lightboxImage')) {
                closeLightbox();
            }
        });
    </script>



@endsection