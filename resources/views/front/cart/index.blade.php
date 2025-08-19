@extends('front.master')
@section('title', 'Cart')

@section('style')
    <style>
        .coupon-section {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .coupon-section .input-group {
            margin-bottom: 10px;
        }

        .coupon-section .alert {
            margin-bottom: 0;
            padding: 8px 12px;
        }

        /* Modern Cart Design */
        .cart-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .cart-header {
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-title {
            font-size: 22px;
            font-weight: 600;
            color: #333;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table th {
            padding: 15px 20px;
            text-align: left;
            background: #f9f9f9;
            color: #555;
            font-weight: 500;
        }

        .cart-table td {
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .cart-product {
            display: flex;
            align-items: center;
        }

        .cart-product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }

        .cart-product-name {
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
        }

        .variant-info {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }

        .color-badge {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 1px solid #eee;
        }

        .size-badge {
            background: #f5f5f5;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
        }

        .quantity-btn {
            width: 32px;
            height: 32px;
            background: #f8f8f8;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .quantity-btn:hover {
            background: #eee;
        }

        .quantity-btn.minus {
            border-radius: 4px 0 0 4px;
        }

        .quantity-btn.plus {
            border-radius: 0 4px 4px 0;
        }

        .quantity-input {
            width: 50px;
            height: 32px;
            text-align: center;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            border-left: none;
            border-right: none;
            -moz-appearance: textfield;
        }

        .quantity-input::-webkit-outer-spin-button,
        .quantity-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .remove-btn {
            color: #ff5252;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.2s;
        }

        .remove-btn:hover {
            color: #ff0000;
        }

        .cart-summary {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 25px;
        }

        .summary-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .summary-total {
            font-weight: 600;
            font-size: 18px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .checkout-btn {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 20px;
        }

        .checkout-btn:hover {
            background: #43A047;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .continue-btn {
            padding: 12px 25px;
            background: #f5f5f5;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .continue-btn:hover {
            background: #eee;
        }

        .update-btn {
            padding: 12px 25px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .update-btn:hover {
            background: #1976D2;
        }
    </style>
@endsection

@section('content')

    <div class="container py-5">
        <!-- Breadcrumb -->
        <div class="bread-crumb flex-w p-b-30">
            <a href="{{route('home')}}" class="stext-109 cl8 hov-cl1 trans-04">
                Home
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>
            <span class="stext-109 cl4">
                Shopping Cart
            </span>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="cart-container">
                    <div class="cart-header">
                        <h2 class="cart-title">Your Shopping Cart</h2>
                        <span>{{ count($cartItems) }} Items</span>
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success mt-3">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                    @endif
                    <form id="update-cart-form" method="POST" action="{{ route('cart.update') }}">
                        @csrf
                        @method('PATCH')
                        @if ($cartItems->count() > 0)

                                <table class="cart-table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Details</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $item)
                                                        <tr>
                                                            <td>
                                                                <div class="cart-product">
                                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                                        alt="{{ $item->product->name }}" class="cart-product-img">
                                                                    <div>
                                                                        <a href="{{route('front.products.show', $item->product)}}"
                                                                            class="cart-product-name">
                                                                            {{ $item->product->name }}
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="variant-info">
                                                                    @if($item->hex_code)
                                                                        <span class="color-badge"
                                                                            style="background-color: {{ $item->hex_code }}"></span>
                                                                    @endif
                                                                    @if($item->size)
                                                                        <span class="size-badge">Size: {{ $item->size }}</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td>${{ number_format($item->product->new_price ?? $item->product->price, 2) }}</td>
                                                            <td>
                                                                <div class="quantity-control">
                                                                    <button type="button" class="quantity-btn minus"
                                                                        onclick="updateQuantity({{ $item->id }}, -1)">
                                                                        <i class="fas fa-minus"></i>
                                                                    </button>
                                                                    <input type="number" name="items[{{ $item->id }}][quantity]"
                                                                        value="{{ $item->quantity }}" min="1" class="quantity-input"
                                                                        id="quantity-{{ $item->id }}">
                                                                    <button type="button" class="quantity-btn plus"
                                                                        onclick="updateQuantity({{ $item->id }}, 1)">
                                                                        <i class="fas fa-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                            </form>
                                            <td>${{ number_format(($item->product->new_price ?? $item->product->price) * $item->quantity, 2) }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="remove-btn">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            </tr>
                                        @endforeach
                            </tbody>
                            </table>

                            <div class="cart-actions">
                                <button type="button" onclick="window.location.href='{{ route('shop') }}'" class="continue-btn">
                                    Continue Shopping
                                </button>
                                <button type="button" onclick="submitUpdateForm()" class="update-btn">
                                    Update Cart
                                </button>
                            </div>

                        @else
                        <div class="alert alert-danger mt-3">Cart Is Empty .</div>

                        <div class="cart-actions">
                            <button type="button" onclick="window.location.href='{{ route('shop') }}'" class="continue-btn">
                                Continue Shopping
                            </button>

                        </div>
                    @endif
                    </form>

                </div>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="cart-summary">
                    <h3 class="summary-title">Order Summary</h3>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>

                    <!-- Coupon Code Section -->
                    <div class="summary-row coupon-section">
                        <form id="apply-coupon" method="POST" action="{{ route('apply.coupon') }}">
                            @csrf
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="coupon_code" placeholder="Coupon Code"
                                    value="{{ $couponCode ?? '' }}">
                                <button class="btn btn-primary" type="submit">Apply</button>
                            </div>
                        </form>

                        @if($couponCode)
                            <div class="alert alert-success">
                                Coupon applied: {{ $couponCode }}
                                @if($discountPercentage)
                                    ({{ $discountPercentage }}% off)
                                @endif
                                <a href="{{ route('remove.coupon') }}" class="text-danger">Remove</a>
                            </div>
                        @endif
                    </div>

                    @if($discountAmount > 0)
                        <div class="summary-row">
                            <span>Discount</span>
                            <span class="text-danger">-${{ number_format($discountAmount, 2) }}</span>
                        </div>
                    @endif

                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Calculated at checkout</span>
                    </div>

                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>

                    <button class="checkout-btn">
                        Proceed to Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
    </div>

@endsection

@section('scripts')
    <script>
        function submitUpdateForm() {
            const form = document.getElementById('update-cart-form');
            if (form) {
                form.submit();
            } else {
                alert('Form not found!');
            }
        }

        function updateQuantity(itemId, delta) {
            const input = document.getElementById(`quantity-${itemId}`);
            let current = parseInt(input.value);
            if (!isNaN(current)) {
                input.value = Math.max(1, current + delta);
            }
        }
    </script>
@endsection