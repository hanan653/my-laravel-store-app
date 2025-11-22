<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
   public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('store.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('store.show', compact('product'));
    }
}
