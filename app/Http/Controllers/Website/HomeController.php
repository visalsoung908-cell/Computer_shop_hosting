<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Model\Brand;
use App\Model\Category;
use App\Model\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Get active brands
        $brands = Brand::where('status', 'active')
            ->latest()
            ->get();

        // Get active categories
        $categories = Category::where('status', 'active')
            ->latest()
            ->get();

        // Get category names for Hero Animation
        $heroCategories = $categories
            ->pluck('name')
            ->filter()
            ->values();

        // Get active products
        $products = Product::with([
            'brand',
            'category',
            'model'
        ])
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        return view(
            'website.home',
            compact(
                'brands',
                'categories',
                'products',
                'heroCategories'
            )
        );
    }
}
