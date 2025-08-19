@extends('admin.master')
@section('title', 'Products')

@section('style')

    <style>
        .product-image {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card:hover .product-image {
            transform: scale(1.03);
        }

        .card {
            transition: all 0.3s ease;
            border-radius: 10px;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        .btn-group .btn {
            border-radius: 5px !important;
        }
    </style>


@endsection
@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="h3 mb-0 text-gray-800">Product Management</h1>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>Add Product
            </a>
        </div>

        <div class="row">
            @foreach($products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <a href="{{route("admin.products.show", ['product' => $product])}}">
                                <img src="{{ asset("storage/$product->image") }}" class="card-img-top product-image"
                                    alt="{{ $product->name }}">
                                @if ($product->is_featured)
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">Featured</span>
                                @endif
                                @if (!$product->is_active)
                                    <span class="badge bg-warning position-absolute top-0 end-50 m-2">Out Of Stock</span>
                                @endif
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">{{ $product->name }}</h5>
                                <h5 class="badge bg-primary ">${{ number_format($product->price, 2) }}</h5>
                            </div>
                            <div class="product-meta mb-3">
                                <span class="badge bg-light text-dark me-1">{{ $product->category->name }}</span>
                                <span class="badge bg-light text-dark me-1">{{ $product->season->name }}</span>
                                <span class="badge bg-light text-dark">{{ $product->ageGroup->name }}</span>
                            </div>
                            <div class="card-footer bg-transparent border-0 pt-0">
                                <div class="d-grid gap-2 d-md-flex justify-content-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.products.edit', ['product'=>$product]) }}"
                                            class="btn btn-sm btn-outline-warning " data-bs-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure?')" data-bs-toggle="tooltip"
                                                title="Delete">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.products.variants.index', $product) }}"
                                            class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Variants">
                                            <i class="bi bi-list-ul"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        // Enable tooltips
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        })
    </script>
@endsection