<!-- Cart -->
@php
use App\Models\Cart;
	$cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();
@endphp
<div class="wrap-header-cart js-panel-cart">
		<div class="s-full js-hide-cart"></div>

		<div class="header-cart flex-col-l p-l-65 p-r-25">
			<div class="header-cart-title flex-w flex-sb-m p-b-8">
				<span class="mtext-103 cl2">
					Your Cart
				</span>

				<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
					<i class="zmdi zmdi-close"></i>
				</div>
			</div>
			
			<div class="header-cart-content flex-w js-pscroll">
				<ul class="header-cart-wrapitem w-full">
 					@foreach($cartItems as $item)
					<li class="header-cart-item flex-w flex-t m-b-12">
						<div class="header-cart-item-img">
							<img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product->name }}">
						</div>

						<div class="header-cart-item-txt p-t-8">
							<a href="{{ route('front.products.show', $item->product->slug) }}" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
								{{ $item->product->name }}
							</a>

							<span class="header-cart-item-info">
								{{ $item->size }} 
							</span>
							@if ($item->product->new_price)
							<span class="header-cart-item-info">
								{{ $item->quantity }} x ${{ number_format($item->product->new_price, 2) }}
							</span>	
							@else
							<span class="header-cart-item-info">
								{{ $item->quantity }} x ${{ number_format($item->product->price, 2) }}
							</span>
							@endif
						</div>
					</li>
					@endforeach
				</ul>
					<div class="header-cart-buttons flex-w w-full">
						<a href="{{ route('cart.index') }}" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-r-8 m-b-10">
							View Cart
						</a>

						<a href="#" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-b-10">
							Check Out
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
