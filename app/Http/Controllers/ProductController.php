<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show list with optional search + pagination
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $query = Product::query();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        // simple pagination so the page doesn't get huge
        $products = $query->orderBy('id', 'asc')->paginate(10)->appends(['search' => $search]);

        return view('products.index', compact('products', 'search'));
    }

    // Show create form
    public function create()
    {
        return view('products.create');
    }

    // Store new product (validated)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price'    => 'required|numeric|min:0',
        ]);

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product added.');
    }

    // Show edit form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Update product (validated)
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price'    => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    // Delete
    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
