<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Brand;
use App\Model\Category;
use App\Model\Models;
use App\Model\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'brand',
            'category',
            'model'
        ])->latest()->get();

        $productCount = Product::count();

        $productActive = Product::where(
            'status',
            'active'
        )->count();

        $productDeactive = Product::where(
            'status',
            'deactive'
        )->count();

        return view(
            'admin.products.index',
            compact(
                'products',
                'productCount',
                'productActive',
                'productDeactive'
            )
        );
    }

    public function create()
    {
        $brands = Brand::all();
        $categories = Category::all();
        $models = Models::all();

        return view(
            'admin.products.create',
            compact(
                'brands',
                'categories',
                'models'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'required|exists:models,id',
            'category_id' => 'required|exists:categories,id',
            'Sku' => 'required|string|max:255|unique:products,Sku',
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,deactive',
        ]);

        /*
         * Upload Image to Railway Volume
         */
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' .
                $request->file('image')->extension();

            $request->file('image')->storeAs(
                'products',
                $imageName,
                'public'
            );
        }

        /*
         * Create Product
         */
        Product::create([
            'brand_id' => $request->brand_id,
            'model_id' => $request->model_id,
            'category_id' => $request->category_id,
            'Sku' => $request->Sku,
            'name' => $request->name,
            'image' => $imageName,
            'description' => $request->description,
            'cost_price' => $request->cost_price,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load([
            'brand',
            'category',
            'model'
        ]);

        return view(
            'admin.products.show',
            compact('product')
        );
    }

    public function edit(Product $product)
    {
        $brands = Brand::all();
        $categories = Category::all();
        $models = Models::all();

        return view(
            'admin.products.edit',
            compact(
                'product',
                'brands',
                'categories',
                'models'
            )
        );
    }

    public function update(
        Request $request,
        Product $product
    ) {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'required|exists:models,id',
            'category_id' => 'required|exists:categories,id',
            'Sku' => 'required|string|max:255|unique:products,Sku,' . $product->id,
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,deactive',
        ]);

        /*
         * Product Data
         */
        $data = [
            'brand_id' => $request->brand_id,
            'model_id' => $request->model_id,
            'category_id' => $request->category_id,
            'Sku' => $request->Sku,
            'name' => $request->name,
            'description' => $request->description,
            'cost_price' => $request->cost_price,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status,
        ];

        /*
         * Upload New Image
         */
        if ($request->hasFile('image')) {

            $imageName = time() . '.' .
                $request->file('image')->extension();

            /*
             * Save new image to Railway Volume
             */
            $request->file('image')->storeAs(
                'products',
                $imageName,
                'public'
            );

            /*
             * Delete old image only if it exists
             * in Laravel public storage.
             *
             * Do not delete old public/products files.
             */
            if (
                $product->image &&
                Storage::disk('public')->exists(
                    'products/' . $product->image
                )
            ) {
                Storage::disk('public')->delete(
                    'products/' . $product->image
                );
            }

            $data['image'] = $imageName;
        }

        /*
         * Update Product
         */
        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        /*
         * Delete image from Laravel public storage
         * only if it exists.
         */
        if (
            $product->image &&
            Storage::disk('public')->exists(
                'products/' . $product->image
            )
        ) {
            Storage::disk('public')->delete(
                'products/' . $product->image
            );
        }

        /*
         * Delete Product
         */
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
