<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::where('status', 'published');

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Product::where('status', 'published')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('products', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->status === 'published', 404);

        $relatedProducts = Product::where('status', 'published')
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->latest()
            ->take(3)
            ->get();

        return view('product', compact('product', 'relatedProducts'));
    }
}
