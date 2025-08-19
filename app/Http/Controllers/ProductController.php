<?php

namespace App\Http\Controllers;

use App\Models\Season;
use App\Models\Product;
use App\Models\AgeGroup;
use App\Models\Category;
use Illuminate\Support\Str;
use GuzzleHttp\Psr7\Request;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Gender;

class ProductController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category', 'season', 'ageGroup'])->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $seasons = Season::all();
        $ageGroups = AgeGroup::all();
        $genders = Gender::all();
        return view('admin.products.create', compact('categories', 'seasons', 'ageGroups', 'genders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        // dd($request->all());
        $validatedProduct = $request->validated();

        if ($request->hasFile('image')) {
            $productImage = $request->file('image');
            $newImageName = time() . '_' . Str::slug($validatedProduct['name']) . '.' . $productImage->extension();
            $folderPath = 'products/category_' . $validatedProduct['category_id'] . '/' . Str::slug($validatedProduct['name']);
            $path = $productImage->storeAs($folderPath, $newImageName, 'public');
            $validatedProduct['image'] = $path;
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $newImageName = time() . '_' . Str::slug($validatedProduct['name']) . '_' . uniqid() . '.' . $image->extension();
                $folderPath = 'products/category_' . $validatedProduct['category_id'] . '/' . Str::slug($validatedProduct['name']) . '/gallery';
                $path = $image->storeAs($folderPath, $newImageName, 'public');
                $galleryPaths[] = $path;
            }
            $validatedProduct['gallery'] = json_encode($galleryPaths);
        }

        Product::create($validatedProduct);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // @dd(  $product->variants->groupBy('color'));
        return view('admin.products.show', get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $seasons = Season::all();
        $ageGroups = AgeGroup::all();
        $genders = Gender::all();
        return view('admin.products.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
    //   dd($request->all());
        $validatedProduct = $request->validated();
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $productImage = $request->file('image');
            $newImageName = time() . '_' . Str::slug($validatedProduct['name']) . '.' . $productImage->extension();
            $folderPath = 'products/category_' . $validatedProduct['category_id'] . '/' . Str::slug($validatedProduct['name']);
            $path = $productImage->storeAs($folderPath, $newImageName, 'public');
            $validatedProduct['image'] = $path;
        }


        $currentGallery = $product->gallery ? json_decode($product->gallery, true) : [];
        // Remove deleted gallery images

        if ($request->has('removed_gallery_images')) {
            $removedIndices = json_decode($request->removed_gallery_images, true);

            $removedIndices = $removedIndices ?? []; // Initialize as empty array if null
            foreach ($removedIndices as $index) {
                if (isset($currentGallery[$index])) {
                    Storage::disk('public')->delete($currentGallery[$index]);
                    unset($currentGallery[$index]);
                }
            }
            // Re-index array after removal
            $currentGallery = array_values($currentGallery);
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $newImageName = time() . '_' . Str::slug($validatedProduct['name']) . '_' . uniqid() . '.' . $image->extension();
                $folderPath = 'products/category_' . $validatedProduct['category_id'] . '/' . Str::slug($validatedProduct['name']) . '/gallery';
                $path = $image->storeAs($folderPath, $newImageName, 'public');
                $currentGallery[] = $path;
            }
        }
        $validatedProduct['gallery'] = json_encode($currentGallery);



        $product->update($validatedProduct);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function archive()
    {
         $products = Product::onlyTrashed()->with('category')->paginate(10);
        return view('admin.products.archive', compact('products'));
    }
    public function deletedproductshow($id)
    {
        $product = Product::withTrashed()->with('category')->find($id);
        return view('admin.products.show', compact('product'));
    }


    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->route('admin.products.archive')->with('success', 'Product restored successfully');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Product $product)
    {
        $product->delete();
        return to_route('admin.products.index')->with('success', 'Product Is In Archive ');
    }
    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        if ($product->image) {
            if (Storage::disk('public')->exists($product->image)) {

                Storage::disk('public')->delete($product->image);
            }
        }

        if ($product->gallery) {
            $galleryImages = json_decode($product->gallery);
            foreach ($galleryImages as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $productFolder = 'products/category_' . $product->category_id . '/' . str::slug($product->name);
        if (Storage::disk('public')->exists($productFolder)) {
            Storage::disk('public')->deleteDirectory($productFolder);
        }

        $product->forceDelete();
        return redirect()->route('admin.products.archive')->with('success', 'Product Deleted Successfully');
    }
}
