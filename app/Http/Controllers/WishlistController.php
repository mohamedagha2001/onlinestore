<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Auth::user()->wishlist;

        return view("front.products.wishlist", compact("categories", "products"));
    }
    // WishlistController.php
    public function toggle(Product $product)
    {
        if (!auth()->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please login to manage wishlist'
            ], 401);
        }

        $user = auth()->user();
        $wasWishlisted = $user->wishlist()->where('product_id', $product->id)->exists();

        if ($wasWishlisted) {
            $user->wishlist()->detach($product->id);
            return response()->json([
                'status' => 'removed',
                'message' => 'Removed from wishlist'
            ]);
        }

        $user->wishlist()->attach($product->id);
        return response()->json([
            'status' => 'added',
            'message' => 'Added to wishlist!'
        ]);
    }
}
