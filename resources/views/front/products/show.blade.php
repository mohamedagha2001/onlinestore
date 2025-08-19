@extends('front.master')
@section('title', 'Shop')

@section('style')

    <style>
        .star-rating {
        font-size: 0;
        white-space: nowrap;
        display: inline-block;
        width: 250px;
        height: 50px;
        overflow: hidden;
        position: relative;
        background: url('data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IiB3aWR0aD0iMjBweCIgaGVpZ2h0PSIyMHB4IiB2aWV3Qm94PSIwIDAgMjAgMjAiIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDIwIDIwIiB4bWw6c3BhY2U9InByZXNlcnZlIj48cG9seWdvbiBmaWxsPSIjREREREREIiBwb2ludHM9IjEwLDAgMTMuMDksNi41ODMgMjAsNy42MzkgMTUsMTIuNzY0IDE2LjE4LDIwIDEwLDE2LjU4MyAzLjgyLDIwIDUsMTIuNzY0IDAsNy42MzkgNi45MSw2LjU4MyAiLz48L3N2Zz4=');
        background-size: contain;
    }

    .star-rating i {
        opacity: 0;
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 20%;
        z-index: 1;
        background: url('data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IiB3aWR0aD0iMjBweCIgaGVpZ2h0PSIyMHB4IiB2aWV3Qm94PSIwIDAgMjAgMjAiIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDIwIDIwIiB4bWw6c3BhY2U9InByZXNlcnZlIj48cG9seWdvbiBmaWxsPSIjRkZERjg4IiBwb2ludHM9IjEwLDAgMTMuMDksNi41ODMgMjAsNy42MzkgMTUsMTIuNzY0IDE2LjE4LDIwIDEwLDE2LjU4MyAzLjgyLDIwIDUsMTIuNzY0IDAsNy42MzkgNi45MSw2LjU4MyAiLz48L3N2Zz4=');
        background-size: contain;
    }

    .star-rating input {
        -moz-appearance: none;
        -webkit-appearance: none;
        opacity: 0;
        display: inline-block;
        width: 20%;
        height: 100%;
        margin: 0;
        padding: 0;
        z-index: 2;
        position: relative;
    }

    .star-rating input:hover+i,
    .star-rating input:checked+i {
        opacity: 1;
    }

    .star-rating i~i {
        width: 40%;
    }

    .star-rating i~i~i {
        width: 60%;
    }

    .star-rating i~i~i~i {
        width: 80%;
    }

    .star-rating i~i~i~i~i {
        width: 100%;
    }
        /* ------------------------ */
        .size-selection-container {
            margin: 25px 0;
        }

        .size-selection {
            font-family: 'Arial', sans-serif;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
            color: #333;
        }

        .size-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .size-option-container {
            position: relative;
        }

        .size-radio {
            position: absolute;
            opacity: 0;
        }

        .size-label {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 4px;
            border: 1px solid #ddd;
            background-color: #fff;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 14px;
            min-width: 40px;
            text-align: center;
        }

        .size-label:hover {
            border-color: #999;
            background-color: #f9f9f9;
        }

        .size-radio:checked+.size-label {
            border-color: #333;
            background-color: #333;
            color: #fff;
        }

        .size-radio:disabled+.size-label {
            opacity: 0.5;
            cursor: not-allowed;
            position: relative;
        }

        .size-radio:disabled+.size-label::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: #e74c3c;
            transform: rotate(-45deg);
        }

        .stock-status {
            display: block;
            font-size: 10px;
            color: #e74c3c;
            margin-top: 2px;
        }

        /* ---------------------------------------- */
        .color-selection {
            margin: 20px 0;
            font-family: 'Arial', sans-serif;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
            color: #333;
        }

        .color-options {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .color-option-container {
            position: relative;
        }

        .color-radio {
            position: absolute;
            opacity: 0;
        }

        .color-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .color-label:hover {
            border-color: #999;
        }

        .color-radio:checked+.color-label {
            border-color: #4537bd;
            background-color: #f5f5f5;
        }

        .color-radio:disabled+.color-label {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .color-preview {
            width: 24px;
            height: 24px;
            border-radius: 4px;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .color-details {
            display: flex;
            flex-direction: column;
        }

        .color-code {
            font-size: 14px;
            color: #555;
        }

        .stock-status {
            font-size: 12px;
            color: #e74c3c;
        }

        .out-of-stock .color-preview {
            position: relative;
        }

        .out-of-stock .color-preview::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: #e74c3c;
            transform: rotate(-45deg);
        }
    </style>
@endsection

@section('content')
    <!-- breadcrumb -->
    <div class="container">
        <div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
            <a href="{{ route('home') }}" class="stext-109 cl8 hov-cl1 trans-04">
                Home
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>

            <a href="#" class="stext-109 cl8 hov-cl1 trans-04">
                {{ $product->gender->name }}
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>

            <a href="#" class="stext-109 cl4">
                {{ $product->category->name }}
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif


    </div>

    <!-- Product   -->
    <section class="sec-product-detail bg0 p-t-65 p-b-60">
        <div class="container">
            <div class="row">
                {{-- images --}}
                <div class="col-md-6 col-lg-7 p-b-30">
                    <div class="p-l-25 p-r-30 p-lr-0-lg">
                        <div class="wrap-slick3 flex-sb flex-w">
                            <div class="wrap-slick3-dots"></div>
                            <div class="wrap-slick3-arrows flex-sb-m flex-w"></div>
                            <div class="slick3 gallery-lb">
                                <div class="item-slick3" data-thumb="{{ asset("storage/$product->image") }}">
                                    <div class="wrap-pic-w pos-relative">
                                        <img src="{{ asset("storage/$product->image") }}" alt="IMG-PRODUCT">
                                        <a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04"
                                            href="{{ asset("storage/$product->image") }}">
                                            <i class="fa fa-expand"></i>
                                        </a>
                                    </div>
                                </div>
                                @if ($product->gallery)
                                    @foreach (json_decode($product->gallery) as $image)
                                        <div class="item-slick3" data-thumb="{{ asset("storage/$image") }}">
                                            <div class="wrap-pic-w pos-relative">
                                                <img src="{{ asset("storage/$image") }}" alt="IMG-PRODUCT">
                                                <a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04"
                                                    href="{{ asset("storage/$image") }}">
                                                    <i class="fa fa-expand"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                {{-- product details --}}
                <div class="col-md-6 col-lg-5 p-b-30">
                    <div class="p-r-50 p-t-5 p-lr-0-lg">
                        <h2 class="mtext-105 cl2 js-name-detail ">
                            {{ $product->name }}
                        </h2>
                        @if ($product->is_featured)
                            <span class="btn btn-warning position-absolute top-0 end-0 m-2">Featured</span>
                        @endif
                        @if (!$product->variants)
                            <span class="btn btn-danger position-absolute top-0 end-50 m-2">Out Of Stock</span>
                        @endif
                        @if ($product->new_price)
                            <span class="mtext-106 cl2">
                                <h2>${{ number_format($product->new_price) }}</h2>
                            </span>
                            <div><span
                                    class="mtext-106 cl2 text-danger">$<del>{{ number_format($product->price) }}</del></span>
                            </div>
                        @else
                            $<span class="mtext-106 cl2">{{ number_format($product->price) }}</span>
                        @endif

                        <p class="stext-102 cl3 p-t-23">
                            {{ $product->description}}
                        </p>
                      <h5>Season:</h5>
                        <p class="btn btn-dark position-absolute top-0 end-0 m-2">
                            {{ $product->season->name}}
                        </p>
                      <h5>Gender:</h5>
                        <p class="btn btn-dark position-absolute top-0 end-0 m-2">
                            {{ $product->gender->name}}
                        </p>
                      <h5>AgeGroup:</h5>
                        <p class="btn btn-dark position-absolute top-0 end-0 m-2">
                            {{ $product->ageGroup->name}}
                        </p>

                        <!-- Variants Section -->
                        <div class="p-t-33">

                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @if ($product->variants && $product->variants->count() > 0)

                                    <!-- Size Variants (Select Dropdown) -->
                                    <div class="size-selection-container">
                                        <div class="size-selection">
                                            <div class="section-title">
                                                Size
                                            </div>
                                            <div class="size-options">
                                                @foreach ($product->variants->unique('size') as $variant)
                                                    <div class="size-option-container">
                                                        <input type="radio" name="size" id="size_{{ $variant->id }}"
                                                            value="{{ $variant->size }}" class="size-radio"
                                                            @if ($variant->stock <= 0) disabled @endif>
                                                        <label for="size_{{ $variant->id }}"
                                                            class="size-label @if ($variant->stock <= 0) out-of-stock @endif">
                                                            {{ $variant->size }}
                                                            @if ($variant->stock <= 0)
                                                                <span class="stock-status">(Out of stock)</span>
                                                            @endif
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- color Variants (Select Dropdown) -->
                                    <div class="color-selection">
                                        <div class="section-title">
                                            Color
                                        </div>
                                        <div class="color-options">
                                            @foreach ($product->variants->unique('hex_code') as $variant)
                                                <div class="color-option-container">
                                                    <input type="radio" name="hex_code" id="color_{{ $variant->id }}"
                                                        value="{{ $variant->hex_code }}" class="color-radio"
                                                        @if ($variant->stock <= 0) disabled @endif>
                                                    <label for="color_{{ $variant->id }}"
                                                        class="color-label @if ($variant->stock <= 0) out-of-stock @endif">
                                                        <div class="color-preview"
                                                            style="background-color: {{ $variant->hex_code }}"></div>
                                                        <div class="color-details">
                                                            <span class="color-code">{{ $variant->hex_code }}</span>
                                                            @if ($variant->stock <= 0)
                                                                <span class="stock-status">(Out of stock)</span>
                                                            @endif
                                                        </div>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <!-- Quantity and Add to Cart -->
                                    <div class="flex-w flex-r-m p-b-10">
                                        <div class="size-204 flex-w flex-m respon6-next">
                                            @csrf
                                            <div class="wrap-num-product flex-w m-r-20 m-tb-10">
                                                <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                                                    <i class="fs-16 zmdi zmdi-minus"></i>
                                                </div>
                                                <input class="mtext-104 cl3 txt-center num-product" type="number"
                                                    name="quantity" value="1" min="1">
                                                <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                                    <i class="fs-16 zmdi zmdi-plus"></i>
                                                </div>
                                            </div>
                                            <button
                                                class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail">
                                                Add to cart
                                            </button>
                                            <x-error-component name="quantity"></x-error-component>
                                        </div>
                                    </div>

                                @endif
                            </form>

                        </div>

                        <!-- Wishlist and Social -->
                        <div class="flex-w flex-m p-l-100 p-t-40 respon7">
                            <div class="flex-m bor9 p-r-10 m-r-11">
                                <x-wishlist-component :product="$product"></x-wishlist-component>
                            </div>

                            <a href="{{ $siteSettings->facebook }}"
                                class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Facebook">
                                <i class="fa fa-facebook"></i>
                            </a>

                            <a href="{{ $siteSettings->x }}"
                                class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="x">
                                <i class="fa fa-x"></i>
                            </a>

                            <a href="{{ $siteSettings->instagram }}"
                                class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Google Plus">
                                <i class="fa fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

             <!-- Related Products -->
   @if ($relatedProducts->count())
<section class="sec-relate-product bg0 p-t-45 p-b-105">
    <div class="container">
        <div class="p-b-45 text-center">
            <h3 class="ltext-106 cl5">
                Related Products
            </h3>
        </div>

        <div class="row g-4">
            @foreach ($relatedProducts as $relatedProduct)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm position-relative">

                        {{-- صورة المنتج --}}
                        <a href="{{ route('front.products.show', $relatedProduct) }}">
                            <img src="{{ asset("storage/{$relatedProduct->image}") }}" 
                                 class="card-img-top" 
                                 alt="{{ $relatedProduct->name }}" 
                                 style="height: 200px; object-fit: cover;">
                           {{-- شارة الخصم أو المميز --}}
                        @if ($relatedProduct->new_price)
                            <span class="badge bg-warning position-absolute top-0 start-0 m-2">
                                {{ round(100 - ($relatedProduct->new_price / $relatedProduct->price) * 100) }}%
                            </span>
                        @endif
                        @if ($relatedProduct->is_featured)
                            <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                Featured
                            </span>
                        @endif
                                </a>

                        {{-- تفاصيل المنتج --}}
                        <div class="card-body text-center">
                            <h6 class="mb-2">
                                <a href="{{ route('front.products.show', $relatedProduct) }}" 
                                   class="text-dark text-decoration-none">
                                    {{ $relatedProduct->name }}
                                </a>
                            </h6>

                            {{-- التقييم --}}
                            <div class="mb-2">
                                @php
                                    $avgRating = $relatedProduct->reviews->avg('rating') ?? 0;
                                @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $avgRating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                                @endfor
                            </div>

                            {{-- السعر --}}
                            @if ($relatedProduct->new_price)
                                <span class="text-danger fw-bold">
                                    ${{ number_format($relatedProduct->new_price, 2) }}
                                </span>
                                <del class="text-muted small">
                                    ${{ number_format($relatedProduct->price, 2) }}
                                </del>
                            @else
                                <span class="fw-bold text-dark">
                                    ${{ number_format($relatedProduct->price, 2) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

            <!-- Product Tabs -->
            <div class="bor10 m-t-50 p-t-43 p-b-40">
                <div class="tab01">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item p-b-10">
                            <a class="nav-link active" data-toggle="tab" href="#reviewes" role="tab">Reviewes And
                                Comments</a>
                        </li>
                        <li class="nav-item p-b-10">
                            <a class="nav-link " data-toggle="tab" href="#description" role="tab">Description</a>
                        </li>
                        <li class="nav-item p-b-10">
                            <a class="nav-link" data-toggle="tab" href="#information" role="tab">Additional
                                information</a>
                        </li>

                    </ul>

                    <div class="tab-content p-t-43">

                        <!-- Reviewes & Comments -->
                        <div class="tab-pane fade show active" id="reviewes" role="tabpanel">
                            <div class="row">
                                <div class="col-sm-10 col-md-8 col-lg-6 m-lr-auto">
                                    @if (Auth::check())
                                        <form action="{{ route('user.products.review', $product) }}" method="POST">
                                            @csrf
                                            <div class="mb-2">
                                                <label>Rating:</label>
                                               <div class="">
    <h2>Rate this product</h2>
    <div class="star-rating">
        <input type="radio" name="rating" value="1"><i></i>
        <input type="radio" name="rating" value="2"><i></i>
        <input type="radio" name="rating" value="3"><i></i>
        <input type="radio" name="rating" value="4"><i></i>
        <input type="radio" name="rating" value="5"><i></i>
    </div>
</div>
                                            </div>
                                            <div class="mb-2">
                                                <label>Comment:</label>
                                                <textarea name="comment" class="form-control"  ></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Submit Review</button>
                                        </form>
                                    @else
                                        <p><a href="{{ route('login') }}">Login</a> to leave a review.</p>
                                    @endif
                                    <h4>Customer Reviews ({{ $product->reviews->count() }})</h4>

                                    @forelse($product->reviews as $review)
                                         <div class="card mb-3">
        <div class="card-body d-flex">
            {{-- User Image --}}
            <img src="{{  asset("storage/public/profile_images/users/".$review->user->id."/".$review->user->image) }}"
                 alt="{{ $review->user->name }}"
                 class="rounded-circle me-3"
                 width="50" height="50">

            <div>
                <div class="d-flex justify-content-between align-items-center">
                    <strong>{{ $review->user->name }}</strong>
                    <small class="text-muted">{{ $review->created_at->diffForHumans() }} ({{ $review->created_at->format('Y-m-d') }})</small>
                </div>

                {{-- Stars --}}
                <div class="mb-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= $review->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                    @endfor
                </div>

                {{-- Comment --}}
                <p class="mb-0">{{ $review->comment }}</p>
            </div>
        </div>
    </div>
                                    @empty
                                        <p>No reviews yet.</p>
                                    @endforelse


                                </div>
                            </div>
                        </div>

                        <!-- Description Tab -->
                        <div class="tab-pane fade " id="description" role="tabpanel">
                            <div class="how-pos2 p-lr-15-md">
                                <p class="stext-102 cl6">
                                    {!! $product->description !!}
                                </p>
                            </div>
                        </div>

                        <!-- Additional Info Tab -->
                        <div class="tab-pane fade" id="information" role="tabpanel">
                            <div class="row">
                                <div class="col-sm-10 col-md-8 col-lg-6 m-lr-auto">
                                    <ul class="p-lr-28 p-lr-15-sm">
                                        <li class="flex-w flex-t p-b-7">
                                            <span class="stext-102 cl3 size-205">
                                                Category
                                            </span>
                                            <span class="stext-102 cl6 size-206">
                                                {{ $product->category->name }}
                                            </span>
                                        </li>
                                        <li class="flex-w flex-t p-b-7">
                                            <span class="stext-102 cl3 size-205">
                                                Gender
                                            </span>
                                            <span class="stext-102 cl6 size-206">
                                                {{ $product->gender->name }}
                                            </span>
                                        </li>
                                        <!-- Add more product attributes as needed -->
                                    </ul>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- SKU and Categories -->
        <div class="bg6 flex-c-m flex-w size-302 m-t-73 p-tb-15">
            <span class="stext-107 cl6 p-lr-25">
                SKU: {{ $product->sku ?? 'N/A' }}
            </span>
            <span class="stext-107 cl6 p-lr-25">
                Categories: {{ $product->category->name }}
            </span>
        </div>
    </section>

   

@endsection

@section('scripts')
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/animsition/js/animsition.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/bootstrap/js/popper.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/select2/select2.min.js') }}"></script>



    <script>
        $(".js-select2").each(function() {
            $(this).select2({
                minimumResultsForSearch: 20,
                dropdownParent: $(this).next('.dropDownSelect2')
            });
        })
    </script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('vendor/daterangepicker/daterangepicker.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/slick/slick.min.js') }}"></script>
    <script src="{{ asset('js/slick-custom.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/parallax100/parallax100.js') }}"></script>
    <script>
        $('.parallax100').parallax100();
    </script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/MagnificPopup/jquery.magnific-popup.min.js') }}"></script>
    <script>
        $('.gallery-lb').each(function() {
            $(this).magnificPopup({
                delegate: 'a',
                type: 'image',
                gallery: {
                    enabled: true
                },
                mainClass: 'mfp-fade'
            });
        });
    </script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/isotope/isotope.pkgd.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        $('.js-addwish-b2, .js-addwish-detail').on('click', function(e) {
            e.preventDefault();
        });

        $('.js-addwish-b2').each(function() {
            var nameProduct = $(this).parent().parent().find('.js-name-b2').html();
            $(this).on('click', function() {
                swal(nameProduct, "is added to wishlist !", "success");
                $(this).addClass('js-addedwish-b2');
                $(this).off('click');
            });
        });

        $('.js-addwish-detail').each(function() {
            var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').html();
            $(this).on('click', function() {
                swal(nameProduct, "is added to wishlist !", "success");
                $(this).addClass('js-addedwish-detail');
                $(this).off('click');
            });
        });

        $('.js-addcart-detail').each(function() {
            var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').html();
            $(this).on('click', function() {
                // Get selected variants
                var selectedVariants = [];
                $('.variant-btn.active').each(function() {
                    selectedVariants.push($(this).data('variant-id'));
                });

                // Get quantity
                var quantity = $('.num-product').val();

                // Add to cart logic here
                swal(nameProduct, "is added to cart !", "success");
            });
        });

        // Variant selection
        $('.variant-btn').on('click', function() {
            var type = $(this).data('type');

            // Remove active class from all buttons of same type
            $('.variant-btn[data-type="' + type + '"]').removeClass('active bg1').addClass('bg0');

            // Add active class to clicked button
            $(this).removeClass('bg0').addClass('active bg1');
        });
    </script>
    <!--===============================================================================================-->
    <script src="{{ asset('vendor/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script>
        $('.js-pscroll').each(function() {
            $(this).css('position', 'relative');
            $(this).css('overflow', 'hidden');
            var ps = new PerfectScrollbar(this, {
                wheelSpeed: 1,
                scrollingThreshold: 1000,
                wheelPropagation: false,
            });

            $(window).on('resize', function() {
                ps.update();
            })
        });
    </script>
    <!--===============================================================================================-->
    <script src="{{ asset('js/main.js') }}"></script>

@endsection
