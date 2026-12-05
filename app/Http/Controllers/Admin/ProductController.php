<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Brand;
use App\Model\Category;
use App\Model\Models;
use App\Model\Product;
use Illuminate\Http\Request;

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

            'brand_id' =>
                'required|exists:brands,id',

            'model_id' =>
                'required|exists:models,id',

            'category_id' =>
                'required|exists:categories,id',

            'Sku' =>
                'required|string|max:255|unique:products,Sku',

            'name' =>
                'required|string|max:255',

            'image' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' =>
                'nullable|string',

            /*
             * Cost Price
             */
            'cost_price' =>
                'required|numeric|min:0',

            /*
             * Selling Price
             */
            'price' =>
                'required|numeric|min:0',

            'stock' =>
                'required|integer|min:0',

            'status' =>
                'required|in:active,deactive',
        ]);


        /*
         * Image
         */
        $imageName = null;

        if ($request->hasFile('image')) {

            $imageName =
                time() . '.' .
                $request->image->extension();

            $request->image->move(
                public_path('products'),
                $imageName
            );
        }


        /*
         * Create Product
         */
        Product::create([

            'brand_id' =>
                $request->brand_id,

            'model_id' =>
                $request->model_id,

            'category_id' =>
                $request->category_id,

            'Sku' =>
                $request->Sku,

            'name' =>
                $request->name,

            'image' =>
                $imageName,

            'description' =>
                $request->description,

            /*
             * Cost Price
             */
            'cost_price' =>
                $request->cost_price,

            /*
             * Selling Price
             */
            'price' =>
                $request->price,

            'stock' =>
                $request->stock,

            'status' =>
                $request->status,
        ]);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Product created successfully.'
            );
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

            'brand_id' =>
                'required|exists:brands,id',

            'model_id' =>
                'required|exists:models,id',

            'category_id' =>
                'required|exists:categories,id',

            /*
             * SKU
             *
             * Ignore current product
             */
            'Sku' =>
                'required|string|max:255|unique:products,Sku,' .
                $product->id,

            'name' =>
                'required|string|max:255',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' =>
                'nullable|string',

            /*
             * Cost Price
             */
            'cost_price' =>
                'required|numeric|min:0',

            /*
             * Selling Price
             */
            'price' =>
                'required|numeric|min:0',

            'stock' =>
                'required|integer|min:0',

            'status' =>
                'required|in:active,deactive',
        ]);


        /*
         * Product Data
         */
        $data = [

            'brand_id' =>
                $request->brand_id,

            'model_id' =>
                $request->model_id,

            'category_id' =>
                $request->category_id,

            'Sku' =>
                $request->Sku,

            'name' =>
                $request->name,

            'description' =>
                $request->description,

            /*
             * IMPORTANT
             * Cost Price
             */
            'cost_price' =>
                $request->cost_price,

            /*
             * Selling Price
             */
            'price' =>
                $request->price,

            'stock' =>
                $request->stock,

            'status' =>
                $request->status,
        ];


        /*
         * Upload New Image
         */
        if ($request->hasFile('image')) {

            /*
             * Delete old image
             */
            if (
                $product->image &&
                file_exists(
                    public_path(
                        'products/' .
                        $product->image
                    )
                )
            ) {

                unlink(
                    public_path(
                        'products/' .
                        $product->image
                    )
                );
            }


            /*
             * Generate new image name
             */
            $imageName =
                time() . '.' .
                $request->image->extension();


            /*
             * Move image
             */
            $request->image->move(
                public_path('products'),
                $imageName
            );


            /*
             * Add image to update data
             */
            $data['image'] = $imageName;
        }


        /*
         * Update Product
         */
        $product->update($data);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Product updated successfully.'
            );
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        /*
         * Delete image
         */
        if (
            $product->image &&
            file_exists(
                public_path(
                    'products/' .
                    $product->image
                )
            )
        ) {

            unlink(
                public_path(
                    'products/' .
                    $product->image
                )
            );
        }


        /*
         * Delete Product
         */
        $product->delete();


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Product deleted successfully.'
            );
    }
}