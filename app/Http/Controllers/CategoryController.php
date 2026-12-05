<?php
namespace App\Http\Controllers;

use App\Model\Category;
use App\Model\Product;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Category List
     * View: categories.index
     */
    public function index(): View
    {
        $categories = Category::latest('id')->get();

        return view('website.categories.index', compact('categories'));
    }

    /**
     * Category Index 2
     * View: categories.index2
     */
    public function index2(): View
    {
        $categories = Category::latest('id')->get();

        return view('website.categories.index2', compact('categories'));
    }

    /**
     * Products by Category
     * View: categories.show
     */
    public function show(string $id): View
    {
        $category = Category::findOrFail($id);

        $products = Product::where('category_id', $category->id)
            ->latest('id')
            ->get();

        return view('website.categories.show', compact(
            'category',
            'products'
        ));
    }
}
