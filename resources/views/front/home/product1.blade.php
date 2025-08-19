<section class="sec-product bg0 p-t-100 p-b-50">
    <div class="container">
        <div class="p-b-32">
            <h3 class="ltext-105 cl5 txt-center respon1">
                Store Overview
            </h3>
        </div>

        <!-- Tab01 -->
        <div class="tab01">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item p-b-10">
                    <a class="nav-link active" data-toggle="tab" href="#best-seller" role="tab">Best Seller</a>
                </li>
                <li class="nav-item p-b-10">
                    <a class="nav-link" data-toggle="tab" href="#featured" role="tab">Featured</a>
                </li>
                <li class="nav-item p-b-10">
                    <a class="nav-link" data-toggle="tab" href="#sale" role="tab">Sale</a>
                </li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content p-t-50">
                <!-- Best Seller Tab -->
                <div class="tab-pane fade show active" id="best-seller" role="tabpanel">
                    <div class="row">
                        @foreach ($products as $product)
                            @if($product->best_seller)
                                <div class="col-sm-6 col-md-4 col-lg-3 p-b-35  ">
                                    <x-product-component :product="$product" :hideWishlist="true"></x-product-component>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Featured Tab -->
                <div class="tab-pane fade" id="featured" role="tabpanel">
                    <div class="row">
                        @foreach ($products as $product)
                            @if($product->is_featured)
                                <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 ">
                                    <x-product-component :product="$product" :hideWishlist="true"></x-product-component>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Sale Tab -->
                <div class="tab-pane fade" id="sale" role="tabpanel">
                    <div class="row">
                        @foreach ($products as $product)
                            @if($product->new_price)
                                <div class="col-sm-6 col-md-4 col-lg-3 p-b-35">
                                    <x-product-component :product="$product" :hideWishlist="true"></x-product-component>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>