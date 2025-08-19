<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Gender;
use App\Models\Review;
use App\Models\Season;
use App\Models\Product;
use App\Models\AgeGroup;
use App\Models\Category;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function home(Request $request)
    {

        // ----------------------------------
        $categories = Category::with('products')->get();
        $genders = Gender::all();
        $products = Product::latest()->where('is_active', true)->paginate(10);



        return view('front.index', [
            'genders' => $genders,
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function ViewAllCategories()
    {

        $categories = Category::all();

        return view('front.category.all_categories', ['categories' => $categories]);
    }



    public function shop(Request $request)
    {

        $products = Product::query()->with('variants')
            ->when($request->gender, function ($q) use ($request) {
                return $q->where('gender_id', $request->gender);
            })
            ->when($request->category, function ($q) use ($request) {
                return $q->where('category_id', $request->category);
            })
            ->when($request->season, function ($q) use ($request) {
                return $q->where('season_id', $request->season);
            })
            ->when($request->age_group, function ($q) use ($request) {
                return $q->where('age_group_id', $request->age_group);
            })
            ->when($request->price_min, function ($q) use ($request) {
                return $q->where('price', '>=', $request->price_min);
            })
            ->when($request->price_max, function ($q) use ($request) {
                return $q->where('price', '<=', $request->price_max);
            })
            ->when($request->sort, function ($q) use ($request) {
                if ($request->sort == 'price_asc') {
                    return $q->orderBy('price', 'asc');
                } elseif ($request->sort == 'price_desc') {
                    return $q->orderBy('price', 'desc');
                }
            }, function ($q) {
                return $q->latest();
            })->where('is_active', true)
            ->paginate(4);

        $genders = Gender::all();
        $categories = Category::all();
        $age_groups = AgeGroup::all();
        $seasons = Season::all();

        // dd($products->withQueryString()->toArray());

        return view('front.products.index', compact('products', 'genders', 'categories', 'age_groups', 'seasons'));
    }
    public function productsearch(Request $request)
    {

        $products = Product::query()
            ->when($request->search, function ($q) use ($request) {
                return $q->search($request->search);
            })->where('is_active', true)->paginate(8);

        $genders = Gender::all();
        $categories = Category::all();
        $age_groups = AgeGroup::all();
        $seasons = Season::all();


        return view('front.products.index', compact('products', 'genders', 'categories', 'age_groups', 'seasons'));
    }



    public function productShow(Product $product)
    {
        $categories = Category::all();

        $product->load([
            'season',
            'gender',
            'ageGroup',
            'reviews' => function ($query) {
                $query->where('status', 1)->with('user');
            }
        ]);

        $reviewCount = $product->reviews->count();
        $averageRating = $product->reviews->avg('rating');

        $relatedProducts = Product::query()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', '1')
            ->take(4)
            ->get();
        // dd($relatedProducts->toArray());

        // dd($relatedProducts);

        return view('front.products.show', compact([
            'product',
            'relatedProducts',
            'categories',
            'reviewCount',
            'averageRating']
        ));
    }
}
