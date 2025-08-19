<?php

namespace App\Http\Controllers;

use App\Models\Size;
use App\Models\Color;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Http\Requests\StoreProductVariantRequest;
use App\Http\Requests\UpdateProductVariantRequest;

class ProductVariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Product $product)
    {
        $variants = $product->variants()->get();
        return view('admin.products.variants.index', compact('product', 'variants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Product $product)
    {
      
        return view('admin.products.variants.create', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductVariantRequest $request, Product $product)
    {
        $product->variants()->create($request->validated());
        return redirect()->route('admin.products.variants.index', $product)->with('success', 'Variant added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product,ProductVariant $variant)
    {

       
        return view('admin.products.variants.edit', compact('product','variant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductVariantRequest $request,Product $product, ProductVariant $variant)
    {
         
         $data=$request->validated();
        $variant->update($data);
        return redirect()->route('admin.products.variants.index', $product)->with('success', 'Variant updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product, ProductVariant $variant)
    {
        $variant->delete();
        return redirect()->route('admin.products.variants.index', $product)->with('success', 'Variant deleted successfully.');
    }
}
