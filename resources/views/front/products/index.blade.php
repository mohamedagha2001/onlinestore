@extends('front.master')
@section('title', 'Shop')


@section('style')
    <style>
        .autocomplete-items {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 99;
            background: white;
            border: 1px solid #ddd;
            max-height: 200px;
            overflow-y: auto;
        }

        .autocomplete-item {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .autocomplete-item:hover {
            background-color: #f5f5f5;
        }

        .search-box {
            position: relative;
        }

        /* ---------------------------------- */
        /* الألوان الأساسية */
        :root {
            --primary-color: #6c7ae0;
            --secondary-color: #f8f9fa;
            --accent-color: #ff4d4d;
            --text-color: #333;
            --light-text: #777;
            --border-color: #e6e6e6;
            --white: #ffffff;
        }

        /* العنصر الرئيسي للتصفية */
        .panel-filter {
            background-color: var(--white);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .wrap-filter {
            padding: 25px;
        }

        /* عنوان التصفية */
        .filter-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .filter-header i {
            color: var(--primary-color);
            font-size: 20px;
            margin-right: 10px;
        }

        .filter-header h3 {
            color: var(--primary-color);
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        /* نموذج التصفية */
        .filter-form {
            width: 100%;
        }

        .filter-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .filter-elements {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            width: 100%;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-weight: 500;
            font-size: 14px;
        }

        .form-select,
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--secondary-color);
            color: var(--text-color);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(108, 122, 224, 0.2);
            outline: none;
        }

        /* نطاق السعر */
        .price-range {
            display: flex;
            flex-direction: column;
        }

        .price-inputs {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .price-inputs input {
            flex: 1;
            min-width: 100px;
        }

        .price-separator {
            color: var(--light-text);
            font-weight: bold;
        }

        /* أزرار التصفية */
        .filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 15px;
            margin-top: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .apply-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .apply-btn:hover {
            background-color: #5a6bd1;
            transform: translateY(-2px);
        }

        .reset-btn {
            background-color: var(--secondary-color);
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }

        .reset-btn:hover {
            background-color: #e9ecef;
            color: var(--accent-color);
        }

        /* زر التصفية الرئيسي */
        .js-show-filter {
            background-color: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .js-show-filter:hover {
            background-color: #5a6bd1;
        }

        .icon-filter,
        .icon-close-filter {
            font-size: 16px;
        }

        /* تأثيرات الحركة */
        .hov-btn3 {
            transition: all 0.4s;
        }

        .hov-btn3:hover {
            box-shadow: 0 5px 15px rgba(108, 122, 224, 0.3);
        }

        /* تصميم متجاوب */
        @media (max-width: 768px) {
            .filter-row {
                flex-direction: column;
            }

            .filter-group {
                min-width: 100%;
            }

            .filter-actions {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endsection


@section('content')
    <!-- Product -->
    <div class="bg0 m-t-23 p-b-140">
        <div class="container">
            <div class="flex-w flex-sb-m p-b-52">
                <div class="flex-w flex-l-m filter-tope-group m-tb-10">
                    <a href="{{route('shop')}}"
                        class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 {{!request('gender') ? 'how-active1' : ''}}"
                        data-filter="*">
                        All Products
                    </a>
                    @foreach ($genders as $gender)
                        <a href="{{route('shop', ['gender' => $gender->id])}}"
                            class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 {{request('gender') == $gender->id ? 'how-active1' : ''}}"
                            data-filter="*">
                            {{$gender->name}}
                        </a>
                    @endforeach
                </div>

                {{-- ----------------------------------------------------------------- --}}


                <div class="flex-w flex-c-m m-tb-10">
                    <div class="flex-c-m stext-106 cl6 size-104 bor4 pointer hov-btn3 trans-04 m-r-8 m-tb-4 js-show-filter">
                        <i class="icon-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-filter-list"></i>
                        <i class="icon-close-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-close dis-none"></i>
                        Filter
                    </div>
 
                </div>

               
                <!-- Filter -->
                <div class="dis-none panel-filter w-full p-t-10">
                    <div class="wrap-filter bg6 w-full p-lr-40 p-t-27 p-lr-15-sm">
                        <div class=" container py-5">
                            <form method="GET" action="{{ route('shop') }}" class="filter-form">
                                <div class="filter-container">
                                    <div class="filter-elements">
                                        <div class="filter-row">
                                            <!-- Gender Filter (hidden but still works) -->
                                            <select name="gender" class="form-select" hidden>
                                                <option value="">All Genders</option>
                                                @foreach ($genders as $gender)
                                                    <option value="{{ $gender->id }}" {{ request('gender') == $gender->id ? 'selected' : '' }}>
                                                        {{ $gender->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- Age Group -->
                                            <div class="filter-group">
                                                <label>Age Group</label>
                                                <select name="age_group" class="form-select">
                                                    <option value="">All</option>
                                                    @foreach ($age_groups as $age_group)
                                                        <option value="{{ $age_group->id }}" {{ request('age_group') == $age_group->id ? 'selected' : '' }}>
                                                            {{ $age_group->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Category -->
                                            <div class="filter-group">
                                                <label>Category</label>
                                                <select name="category" class="form-select">
                                                    <option value="">All</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Season -->
                                            <div class="filter-group">
                                                <label>Season</label>
                                                <select name="season" class="form-select">
                                                    <option value="">All</option>
                                                    @foreach ($seasons as $season)
                                                        <option value="{{ $season->id }}" {{ request('season') == $season->id ? 'selected' : '' }}>
                                                            {{ $season->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="filter-row">
                                            <!-- Price Range -->
                                            <div class="filter-group price-range">
                                                <label>Price Range</label>
                                                <div class="price-inputs">
                                                    <input type="number" name="price_min" class="form-control"
                                                        placeholder="Min" value="{{ request('price_min') }}">
                                                    <span class="price-separator">-</span>
                                                    <input type="number" name="price_max" class="form-control"
                                                        placeholder="Max" value="{{ request('price_max') }}">
                                                </div>
                                            </div>

                                            <!-- Sort Options -->
                                            <div class="filter-group">
                                                <label>Sort By</label>
                                                <select name="sort" class="form-select">
                                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                                                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                                </select>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="filter-actions">
                                                <button type="submit" class="btn apply-btn">
                                                    <i class="fa fa-check"></i> Apply
                                                </button>
                                                <a href="{{ route('shop') }}" class="btn reset-btn">
                                                    <i class="fa fa-undo"></i> Reset
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Product --}}
            <div class="row isotope-grid">
                @foreach($products as $product)
                    <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item gender-{{ $product->gender->id }}">
                        <x-product-component :product="$product"  ></x-product-component>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex-c-m flex-w w-full p-t-45">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
 