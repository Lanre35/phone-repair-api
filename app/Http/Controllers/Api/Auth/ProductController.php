<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'code' => 200,
            'products' => Product::all(),
            'message' => 'Products retrieved successfully.'
        ], 200);
    }

    public function store(Request $request)
    {
        // dd('okk');

        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_abbreviation' => 'required|string|max:10'
        ]);


        $saveProduct = Product::create([
            'product' => $request->input('product_name'),
            'abbreviation' => $request->input('product_abbreviation')
        ]);

        return response()->json([
            'success' => true,
            'code' => 200,
            'data' => $saveProduct,
            'message' => 'Product created successfully.'
        ], 200);
    }

    public function show(Product $product)
    {
        $product = Product::find($product->id);
        return response()->json([
            'success' => true,
            'code' => 200,
            'product' => $product,
            'message' => 'Product retrieved successfully.'
        ], 200);
    }

    public function update(Request $request, Product $product)
    {
        $product = Product::find($product->id);
        
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_abbreviation' => 'required|string|max:10'
        ]);


        $product->update([
            'product' => $request->input('product_name'),
            'abbreviation' => $request->input('product_abbreviation')
        ]);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Product updated successfully.'
        ], 200);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Product deleted successfully.'
        ], 200);
    }
}
