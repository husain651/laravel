<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        $branches = Branch::where('is_active', true)->get();

        return view('home', compact('featuredProducts', 'branches'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function branches(): View
    {
        $branches = Branch::where('is_active', true)->get();

        return view('branches', compact('branches'));
    }

    public function contact(): View
    {
        return view('contact');
    }
}
