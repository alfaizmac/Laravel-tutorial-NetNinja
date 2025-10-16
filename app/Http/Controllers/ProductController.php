<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index() {

        $products = Product::with('brand')->orderBy('created_at', 'desc')->paginate(10);

        return view('product.index', ["products" => $products]);
    }

    public function show(Product $product) {
        $product->load('brand');

        return view('product.show', ["product" => $product]);
    }

    public function create() {
        $brand = Brand::all();

        return view('product.create', ["brands" => $brand]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:1|max:100',
            'description' => 'required|string|min:20|max:500',
            'brand_id' => 'required|exists:brands,id',
        ]);

        Product::create($validated);

        return redirect()->route('product.index')->with('success', 'Product created successfully.');

    }

    public function delete(Product $product) {
        $product->delete();

        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }
}
