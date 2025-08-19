<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Carbon\Traits\Difference;
use Illuminate\Http\Request;
use Binafy\LaravelCart\Facades\LaravelCart;

class CartController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $cartItems = auth()->user()->cartItems()
            ->with('product')
            ->where('user_id', auth()->id())
            ->get();

        // Calculate subtotal
        $subtotal = $cartItems->sum(function ($item) {
            $product_price = $item->product->new_price ?? $item->product->price;
            return $product_price * $item->quantity;
        });

        // Initialize discount variables
        $discountAmount = 0;
        $couponCode = null;
        $discountPercentage = 0;
        
        // Check for applied coupon
        if (session('coupon')) {
            $coupon = session('coupon');
            $couponCode = $coupon['code'];

            if ($coupon['type'] == 'percentage') {
                $discountPercentage = $coupon['value'];
                $discountAmount = $subtotal * ($discountPercentage / 100);
            } else {
                // Fixed amount discount
                $discountAmount = min($coupon['value'], $subtotal);
            }
        }

        $total = $subtotal - $discountAmount;

        $categories = Category::all();

        return view('front.cart.index', compact(
            'categories',
            'cartItems',
            'subtotal',
            'total',
            'discountAmount',
            'couponCode',
            'discountPercentage'
        ));
    }

    public function addtocart(Request $request, Product $product)
    {
        // dd($request->all());
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        // ------------------------------

        if (!$request->has(['size', 'hex_code'])) {
            return back()->with('error', 'Please select both color and size');
        }
        // ------------------------------

        $selectedVariant = $product->variants()
            ->where('hex_code', $request->hex_code)
            ->where('size', $request->size)
            ->first();
        // dd($selectedVariant );

        if (!$selectedVariant) {
            return back()->with('error', 'This product variant is not available');
        }

        // ------------------------------
        $requestedQuantity = $request->input('quantity', 1);

        // ------------------------------
        $is_exist = auth()->user()->cartItems()
            ->where('product_id', $product->id)
            ->where('hex_code', $request->hex_code)
            ->where('size', $request->size)
            ->exists();
        // ------------------------------

        if ($is_exist) {
            $cartItem = auth()->user()->cartItems()
                ->where('product_id', $product->id)
                ->where('hex_code', $request->hex_code)
                ->where('size', $request->size)->first();
            // dd($cartItem );


            // ------------------------------
            if ($requestedQuantity > $selectedVariant->stock) {
                $available = $selectedVariant->stock;
                return back()->with('error', "Not enough stock. You can add up to $available more");
            }
            // ------------------------------

            //add if exists
            $cartItem->increment('quantity', $requestedQuantity);

            $selectedVariant->decrement('stock', $requestedQuantity);

            return redirect()->back()->with('success', 'Quantity Increased !');
        } else {
            // ------------------------------
            if ($requestedQuantity > $selectedVariant->stock) {
                return back()->with('error', 'Not Enough In Stock');
            }
            // ------------------------------


            // Add To Cart 
            Cart::create([
                'product_id' => $product->id,
                'user_id' => auth()->user()->id,
                'quantity' => $requestedQuantity,
                'hex_code' => $request->hex_code,
                'size' => $request->size,
                'variant_id' => $selectedVariant->id
            ]);

            $selectedVariant->decrement('stock', $requestedQuantity);

            return redirect()->back()->with('success', 'Added To Cart Successfully');
        }
        // ------------------------------
    }


    public function updatecart(Request $request)
    {
        foreach ($request->items as $itemId => $itemData) {
            $cartItem = auth()->user()->cartItems()->findOrFail($itemId);

            $selectedVariant = $cartItem->product->variants()
                ->where('hex_code', $cartItem->hex_code)
                ->where('size', $cartItem->size)
                ->first();

            if (!$selectedVariant) {
                return back()->with('error', "Product variant not found.");
            }

            $oldQty = $cartItem->quantity;
            $newQty = $itemData['quantity'];
            $difference = abs($oldQty - $newQty);

            if ($newQty > $oldQty) {
                if ($selectedVariant->stock < $difference) {
                    return back()->with('error', "Not enough stock for product {$cartItem->product->name}.");
                }

                $cartItem->increment('quantity', $difference);
                $selectedVariant->decrement('stock', $difference);
            } elseif ($newQty < $oldQty) {
                $cartItem->decrement('quantity', $difference);
                $selectedVariant->increment('stock', $difference);
            }

            $cartItem->update([
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Cart updated successfully.');
    }


    public function removefromcart($itemId)
    {
        $item = Cart::find($itemId);

        if ($item->user_id !== auth()->id()) {
            return back()->with('error', 'You are not authorized to remove this item.');
        }

        // Find the related product variant
        $selectedVariant = $item->product->variants()
            ->where('hex_code', $item->hex_code)
            ->where('size', $item->size)
            ->first();

        if ($selectedVariant) {
            $selectedVariant->increment('stock', $item->quantity);
        }

        // Delete the cart item
        $item->delete();

        return back()->with('success', 'Item removed from cart successfully.');
    }
}
