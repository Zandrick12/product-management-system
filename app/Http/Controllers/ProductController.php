<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RecentActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 🏠 1. Show all products (GET /products)
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // ➕ 2. Show form to add product (GET /products/create)
    public function create()
    {
        return view('products.create');
    }

    // 💾 3. Save new product and log "Added" activity (POST /products)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);

        // ✅ Log activity
        RecentActivity::create([
            'product_name' => $product->name,
            'action' => 'Added',
            'created_at' => now(),
        ]);

        return redirect()->route('products.index')->with('success', '✅ Product added successfully!');
    }

    // 👁 4. Show single product (GET /products/{product})
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // ✏️ 5. Show edit form (GET /products/{product}/edit)
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 🔄 6. Update product and log "Edited" activity (PUT/PATCH /products/{product})
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        // Log recent activity
        RecentActivity::create([
            'product_name' => $product->name,
            'action' => 'Edited',
        ]);

        return redirect()->route('products.index')->with('success', '✅ Product updated successfully!');
    }

    // 🗑 7. Delete product and log "Deleted" activity (DELETE /products/{product})
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Save product name before deleting
        $productName = $product->name;

        $product->delete();

        // Log recent activity
        RecentActivity::create([
            'product_name' => $productName,
            'action' => 'Deleted',
        ]);

        return redirect()->route('products.index')->with('success', '🗑 Product deleted successfully!');
    }
}
