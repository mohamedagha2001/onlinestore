 <div class="d-inline">
                            @if ($product->is_featured)
                                <span class="badge bg-success position-absolute top-0 end-0 m-2 ">Featured</span>
                            @endif
                            @if (is_null($product->variants) || $product->variants->sum('stock') == 0)
                                <span class="badge bg-danger position-absolute top-0 end-50 m-2">Out Of Stock</span>
                            @endif
                            @if ($product->new_price)
                                <span
                                    class="badge bg-warning position-absolute top-0 end-50 m-2">{{ round(100 - ($product->new_price / $product->price) * 100) }}%
                                    OFF</span>
                            @endif
                        </div>
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <a href="{{ route('front.products.show', $product) }}">
                                    <img src="{{ asset("storage/$product->image") }}" alt="IMG-PRODUCT">
                                </a>
                                <div class="block2-btn   cl2 size-102  hov-btn p-lr-15 trans-04 js-show-modal1">
                                    <x-wishlist-component :product="$product"></x-wishlist-component>
                                </div>
                            </div>



                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l">
                                    <a href="{{ route('front.products.show', $product) }}"
                                        class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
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
                            </div>
                        </div>