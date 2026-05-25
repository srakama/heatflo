<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function contact()
    {
        return view('contact');
    }

    public function catalog()
    {
        $categories = Category::withCount('products')->get();
        $products = Product::with(['category', 'brand', 'variants'])
            ->limit(12)
            ->get();
        
        return view('catalog.index', compact('categories', 'products'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->with(['category', 'brand', 'variants'])
            ->get();
        
        // Get accessories for this category
        $accessories = Product::where('category_id', function($query) {
                $query->select('id')->from('categories')->where('slug', 'accessories')->limit(1);
            })
            ->with(['category', 'brand', 'variants'])
            ->take(4)
            ->get();
        
        return view('catalog.category', compact('category', 'products', 'accessories'));
    }

    public function product($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'brand', 'variants.attributes', 'compatibilities'])
            ->firstOrFail();
        
        return view('catalog.product', compact('product'));
    }

    public function electricalServices()
    {
        return view('electrical-services');
    }

    public function fireplaces()
    {
        return view('fireplaces');
    }
}
