<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $products = Product::when($search, function ($query) use ($search) {
        $query->where('name', 'like', "%$search%")
              ->orWhere('serial_number', 'like', "%$search%");
   })->latest()->paginate(10)->withQueryString();
   
    return view('products.index', compact('products'));
}    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'serial_number' => 'required|max:100|unique:products',
            'purchase_date' => 'required|date|before_or_equal:today',
            'warranty_expiry' => 'required|date|after:purchase_date'
        ]);

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'serial_number' => 'required|max:100|unique:products,serial_number,' . $product->id,
            'purchase_date' => 'required|date|before_or_equal:today',
            'warranty_expiry' => 'required|date|after:purchase_date'
        ]);

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->claims()->exists()) {
            return back()->with('error', 'Product has existing claims.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}