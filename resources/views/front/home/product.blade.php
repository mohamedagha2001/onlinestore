<!-- Product -->
<section class="bg0 p-t-23 p-b-130 ">
    <div class="container ">
        <div class="p-b-10">
            <h3 class="ltext-103 cl5">
                Product Overview
            </h3>
        </div>

        <div class="flex-w flex-sb-m p-b-52">
            <div class="flex-w flex-l-m filter-tope-group m-tb-10">
                <button class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 how-active1" data-filter="*">
                    All Products
                </button>
                @foreach ($genders as $gender)
                    <button class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5" data-filter=".gender-{{ $gender->id }}">
                        {{ $gender->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="row isotope-grid ">
            @foreach ($products as $product)
                <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item gender-{{ $product->gender->id }}">
                    <x-product-component :product="$product" :hideWishlist="true"></x-product-component>
                </div>
            @endforeach
        </div>


    </div>
</section>
@section('scripts')

    <!-- Include Isotope library -->
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
 
@endsection








































{{-- --------------------------------------------------another code --}}

{{-- <!-- Product -->
<section class="bg0 p-t-23 p-b-130">
    <div class="container">
        <div class="p-b-10">
            <h3 class="ltext-103 cl5">
                Product Overview
            </h3>
        </div>

        <div class="flex-w flex-sb-m p-b-52">
            <!-- فلترة حسب الجنس -->
            <div class="flex-w flex-l-m filter-tope-group m-tb-10">
                <a href="{{ route('home') }}"
                    class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 {{ !request('gender_id') ? 'how-active1' : '' }}">
                    All Products
                </a>

                @foreach ($genders as $gender)
                <a href="{{ route('home', ['gender_id' => $gender->id]) }}"
                    class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 {{ request('gender_id') == $gender->id ? 'how-active1' : '' }}">
                    {{ $gender->name }}
                </a>
                @endforeach
                <a href="{{ route('home', ['sale' => 1]) }}"
                    class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 {{ request('sale') ? 'how-active1' : '' }}">
                    Sale
                </a>
            </div>

            <!-- فلترة متقدمة -->
            <div class="flex-w flex-c-m m-tb-10">
                <div class="flex-c-m stext-106 cl6 size-104 bor4 pointer hov-btn3 trans-04 m-r-8 m-tb-4 js-show-filter">
                    <i class="icon-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-filter-list"></i>
                    <i class="icon-close-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-close dis-none"></i>
                    Filter
                </div>
            </div>

            <!-- لوحة الفلترة -->
            <div class="dis-none panel-filter w-full p-t-10">
                <div class="wrap-filter flex-w bg6 w-full p-lr-40 p-t-27 p-lr-15-sm">
                    <form action="{{ route('home') }}" method="GET">
                        <!-- فلترة السعر -->
                        <div class="filter-col2 p-r-15 p-b-27">
                            <div class="mtext-102 cl2 p-b-15">
                                Price
                            </div>
                            <div class="flex-w p-t-4 m-r--5">
                                <input type="number" name="price_min" placeholder="Min"
                                    value="{{ request('price_min') }}" class="m-r-5" style="width: 100px;">
                                <input type="number" name="price_max" placeholder="Max"
                                    value="{{ request('price_max') }}" style="width: 100px;">
                            </div>
                        </div>

                        <!-- ترتيب النتائج -->
                        <div class="filter-col1 p-r-15 p-b-27">
                            <div class="mtext-102 cl2 p-b-15">
                                Sort By
                            </div>
                            <select name="sort" class="form-control">
                                <option value="">Default</option>
                                <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>Price:
                                    Low to High</option>
                                <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Price:
                                    High to Low</option>
                                <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>Newest</option>
                            </select>
                        </div>

                        <!-- إخفاء معاملات الفلترة الحالية -->
                        @if(request('gender_id'))
                        <input type="hidden" name="gender_id" value="{{ request('gender_id') }}">
                        @endif

                        <button type="submit"
                            class="flex-c-m stext-101 cl0 size-103 bg1 bor1 hov-btn1 p-lr-15 trans-04">
                            Apply Filters
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- عرض المنتجات -->
        <div class="row">
            @forelse ($products as $product)
            <div class="col-sm-6 col-md-4 col-lg-3 p-b-35">
                <!-- Block2 -->
                <div class="block2">
                    <div class="block2-pic hov-img0">
                        <img src="{{ asset(" storage/$product->image") }}" alt="{{ $product->name }}">
                        <a href="#"
                            class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                            Quick View
                        </a>
                    </div>

                    <div class="block2-txt flex-w flex-t p-t-14">
                        <div class="block2-txt-child1 flex-col-l">
                            <a href="#" class="stext-104 cl4 hov-cl1 trans-04 p-b-6">
                                {{ $product->name }}
                            </a>
                            @if ($product->new_price)
                            <span class="stext-105 cl3 text-danger">
                                ${{ number_format($product->new_price, 2) }}
                            </span>
                            <del class="stext-106 cl6 text-decoration-line-through ml-2">
                                ${{ number_format($product->price, 2) }}
                            </del>
                            @else
                            <span class="stext-105 cl3">
                                ${{ number_format($product->price, 2) }}
                            </span>
                            @endif
                        </div>

                        <div class="block2-txt-child2 flex-r p-t-3">
                            <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                <img class="icon-heart1 dis-block trans-04"
                                    src="{{ asset('front-assets/images/icons/icon-heart-01.png') }}" alt="Wishlist">
                                <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                    src="{{ asset('front-assets/images/icons/icon-heart-02.png') }}" alt="Wishlist">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-center">No products found.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination مع الحفاظ على معاملات الفلترة -->
        <div class="flex-c-m flex-w w-full p-t-38">
            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
            <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}"
                class="flex-c-m how-pagination1 trans-04 m-all-7 {{ $products->currentPage() == $page ? 'active-pagination1' : '' }}">
                {{ $page }}
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- JavaScript للتحكم بعرض/إخفاء لوحة الفلترة -->
<script>
    document.querySelector('.js-show-filter').addEventListener('click', function () {
        document.querySelector('.panel-filter').classList.toggle('dis-none');
    });
</script> --}}