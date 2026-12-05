<?php
namespace App\Http\Controllers;

use App\Model\Brand;
use App\Model\Product;
use Illuminate\View\View;

class BrandController extends Controller
{
    /**
     * Display Brand Index Page
     * View: resources/views/brands/index.blade.php
     */
    public function index(): View
    {
        $brands = Brand::latest('id')->get();

        return view('website.brands.index', compact('brands'));
    }

    /**
     * Display Brand Index2 Page
     * View: resources/views/brands/index2.blade.php
     */
    public function index2(): View
    {
        $brands = Brand::latest('id')->get();

        return view('website.brands.index2', compact('brands'));
    }

    /**
     * Display products by selected brandf
     * View: resources/views/brands/show.blade.php
     */
    public function show(string $id): View
    {
        $brand = Brand::findOrFail($id);

        $products = Product::where('brand_id', $brand->id)
            ->latest('id')
            ->get();

        return view('website.brands.show', compact('brand', 'products'));
    }
}
