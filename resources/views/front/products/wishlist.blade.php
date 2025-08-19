@extends('front.master')
@section('title', 'Wishlist')

@section('content')
    <div class="container">
        <div class="wishlist-title">
            <h2 class="p-2">My wishlist</h2>
        </div>
        <div class="wishlist-table-container">
            <table class="table table-wishlist mb-0">
                <thead>
                    <tr>
                        <th class="thumbnail-col"></th>
                        <th class="product-col">Product</th>
                        <th class="price-col">Price</th>
                        <th class="action-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="product-row">
                            <td>
                                <figure class="product-image-container">
                                    <a href="{{ route('front.products.show', $product) }}" class="product-image">
                                        <img src="{{ asset("storage/$product->image") }}" alt="{{ $product->name }}"
                                            width="150px">
                                    </a>
                                </figure>
                            </td>
                            <td>
                                <h5 class="product-title">
                                    <a href="{{ route('front.products.show', $product) }}">{{ $product->name }}</a>
                                </h5>
                            </td>
                            <td class="price-box">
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
                            </td>
                            <td class="action">
                                <a href="{{ route('front.products.show', $product) }}"
                                    class="btn btn-hover-icon btn-soft-info btn-rounded mb-2" title="Quick View"
                                    style="min-width: 120px; transition: all 0.3s ease;">
                                    <i class="fas fa-eye mr-1"></i> Quick View
                                </a>

                                @if (!is_null($product->variants) && $product->variants->sum('stock') > 0)
                                    <button class="btn btn-hover-icon btn-soft-dark btn-add-cart btn-rounded mb-2"
                                        data-product-id="{{ $product->id }}" style="min-width: 120px; transition: all 0.3s ease;">
                                        <i class="fas fa-shopping-cart mr-1"></i> ADD TO CART
                                    </button>
                                @else
                                    <button class="btn btn-outline-danger btn-disabled btn-rounded mb-2"
                                        style="min-width: 120px; cursor: not-allowed;" disabled>
                                        <i class="fas fa-times-circle mr-1"></i> OUT OF STOCK
                                    </button>
                                @endif
                                <x-wishlist-component :product="$product"></x-wishlist-component>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div><!-- End .cart-table-container -->
    </div>
@endsection