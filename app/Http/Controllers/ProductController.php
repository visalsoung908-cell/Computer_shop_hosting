<?php

namespace App\Http\Controllers;

use App\Model\Product;
use App\Model\Brand;
use App\Model\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * =========================================================
     * PRODUCT LIST (Simple)
     * =========================================================
     */
    public function index()
    {
        $products = Product::with([
            'brand',
            'category',
            'model'
        ])
            ->where('status', 'active')
            ->latest()
            ->get();

        return view(
            'website.products.index',
            compact('products')
        );
    }


    /**
     * =========================================================
     * PRODUCT LIST (Advanced - with Filter, Sort, Pagination)
     * =========================================================
     */
    public function index2(Request $request)
    {
        /* =====================================================
           BASE QUERY
        ===================================================== */
        $query = Product::with([
            'brand',
            'category',
            'model'
        ])
            ->where('status', 'active');


        /* =====================================================
           FILTER BY BRAND
        ===================================================== */
        if ($request->filled('brands')) {
            $query->whereIn('brand_id', $request->brands);
        }


        /* =====================================================
           FILTER BY CATEGORY
        ===================================================== */
        if ($request->filled('categories')) {
            $query->whereIn('category_id', $request->categories);
        }


        /* =====================================================
           FILTER BY PRICE (Min / Max)
        ===================================================== */
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }


        /* =====================================================
           FILTER BY PRICE RANGE (Quick Options)
        ===================================================== */
        if ($request->filled('price_range')) {

            switch ($request->price_range) {

                case 'under_700':
                    $query->where('price', '<', 700);
                    break;

                case '700_1200':
                    $query->whereBetween('price', [700, 1200]);
                    break;

                case 'over_1200':
                    $query->where('price', '>', 1200);
                    break;
            }
        }


        /* =====================================================
           FILTER BY STOCK
        ===================================================== */
        if ($request->filled('in_stock')) {
            $query->where('stock', '>', 0);
        }


        /* =====================================================
           SORT
        ===================================================== */
        $sort = $request->get('sort', 'newest');

        switch ($sort) {

            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;

            default:
                $query->latest();
                break;
        }


        /* =====================================================
           PAGINATION
        ===================================================== */
        $products = $query->paginate(12);


        /* =====================================================
           FILTER DATA (Brands + Categories with Product Count)
        ===================================================== */
        $brands = Brand::where('status', 'active')
            ->withCount([
                'products' => function ($q) {
                    $q->where('status', 'active');
                }
            ])
            ->orderBy('name', 'asc')
            ->get();


        $categories = Category::where('status', 'active')
            ->withCount([
                'products' => function ($q) {
                    $q->where('status', 'active');
                }
            ])
            ->orderBy('name', 'asc')
            ->get();


        /* =====================================================
           RETURN VIEW
        ===================================================== */
        return view(
            'website.products.index2',
            compact(
                'products',
                'brands',
                'categories'
            )
        );
    }


    /**
     * =========================================================
     * PRODUCT DETAIL
     * =========================================================
     */
    public function show($id)
    {
        /* =====================================================
           CURRENT PRODUCT
        ===================================================== */
        $product = Product::with([
            'brand',
            'category',
            'model'
        ])
            ->where('status', 'active')
            ->findOrFail($id);


        /* =====================================================
           SIMILAR PRODUCTS
        ===================================================== */
        $similarProducts = Product::with([
            'brand',
            'category',
            'model'
        ])
            ->where('status', 'active')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();


        /* =====================================================
           RETURN VIEW
        ===================================================== */
        return view(
            'website.products.show',
            compact(
                'product',
                'similarProducts'
            )
        );
    }
    /**
 * =========================================================
 * SEARCH PAGE
 * =========================================================
 */
public function search(Request $request)
{
    $keyword = $request->input('q', '');

    $products = Product::with(['brand', 'category', 'model'])
        ->where('status', 'active')
        ->where(function ($query) use ($keyword) {
            $query->where('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('description', 'LIKE', "%{$keyword}%")
                  ->orWhere('sku', 'LIKE', "%{$keyword}%")
                  ->orWhereHas('brand', function ($q) use ($keyword) {
                      $q->where('name', 'LIKE', "%{$keyword}%");
                  })
                  ->orWhereHas('category', function ($q) use ($keyword) {
                      $q->where('name', 'LIKE', "%{$keyword}%");
                  });
        })
        ->latest()
        ->paginate(12);

    return view('website.products.search', compact('products', 'keyword'));
}


/**
 * =========================================================
 * LIVE SEARCH (AJAX)
 * =========================================================
 */
public function liveSearch(Request $request)
{
    $keyword = $request->input('q', '');

    if (strlen($keyword) < 2) {
        return response()->json([]);
    }

    $products = Product::with(['brand', 'category'])
        ->where('status', 'active')
        ->where(function ($query) use ($keyword) {
            $query->where('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('description', 'LIKE', "%{$keyword}%")
                  ->orWhere('sku', 'LIKE', "%{$keyword}%")
                  ->orWhereHas('brand', function ($q) use ($keyword) {
                      $q->where('name', 'LIKE', "%{$keyword}%");
                  })
                  ->orWhereHas('category', function ($q) use ($keyword) {
                      $q->where('name', 'LIKE', "%{$keyword}%");
                  });
        })
        ->latest()
        ->take(8)
        ->get();

    $results = $products->map(function ($product) {
        return [
            'id'       => $product->id,
            'name'     => $product->name,
            'price'    => $product->price,
            'image'    => $product->image ? asset('products/' . $product->image) : null,
            'brand'    => $product->brand->name ?? null,
            'category' => $product->category->name ?? null,
            'url'      => route('website.product-detail', $product->id),
        ];
    });

    return response()->json($results);
}
}