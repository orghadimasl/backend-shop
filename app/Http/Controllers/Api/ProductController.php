<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'List data produk',
            'products' => $product
        ],200);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->first();

        if(!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk tidak di temukan'
            ],404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Data Produk: ' . $product->name,
            'product' => $product
        ],200);
    }
}
