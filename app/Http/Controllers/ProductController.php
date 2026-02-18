<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('prodname', 'like', "%{$search}%")
                  ->orWhere('productid', 'like', "%{$search}%");
            });
        }

        // Sorting
        if ($request->filled('sort')) {
            $sort = $request->sort;
            $dir = $request->input('dir', 'asc');
            
            // Map virtual columns to actual DB columns
            $map = [
                'code' => 'productid',
                'name' => 'prodname',
                'status' => 'discontd' 
            ];

            if (isset($map[$sort])) {
                $query->orderBy($map[$sort], $dir);
            } else {
                 // Fallback for non-DB columns or default
                 $query->orderBy('prodname', $dir);
            }
        } else {
            $query->orderBy('prodname');
        }

        $products = $query->paginate(10);
        return view('product.index', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            // 'code' => 'required|string|unique:sales_product,productid|max:50', // Legacy code might just be auto-increment ID?
            // Assuming productid is not auto-increment string code
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean'
        ]);
        
        // Check if code is provided (if productid is string)
        $code = $request->input('code', strtoupper(substr($validated['name'], 0, 3)) . rand(100,999));

        Product::create([
            'prodname' => $validated['name'],
            'productid' => $code, // Assuming manual string code
            'discontd' => $request->has('is_active') ? 0 : 1
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $product->update([
            'prodname' => $validated['name'],
            'discontd' => $request->has('is_active') ? 0 : 1
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
