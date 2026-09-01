<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Product::latest()->get();
        return view('product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product=$request->validate([
            'product_name'=>'required|string|min:3|max:25',
            'product_description'=>'string|nullable',
            'slug'=>'required|min:3|max:25|string|unique:products,slug',
            'is_active'=>'required|boolean'
        ]);

        Product::create($product);
        return redirect()
                ->route('product.index')
                ->with('success', 'Product added successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated=$request->validate([
            'product_name'=>'require|string|min:3|max:25',
            'product_description'=>'string|nullable',
            'slug'=>'require|min:3|max:25|string|unique:products,slug' . $product->id,
            'is_active'=>'require|boolean'
        ]);

        $product->update($validated);
        return redirect()
                ->route('product.index')
                ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()
                ->route('product.index')
                ->with('success', 'Product deleted successfully!');
    }
}
