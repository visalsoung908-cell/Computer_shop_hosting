<?php

namespace App\Http\Controllers;

use App\Model\Product;

class WishlistController extends Controller
{
    /**
     * Display Wishlist
     */
    public function index()
    {
        // Get wishlist from session
        $wishlist = session()->get('wishlist', []);

        return view(
            'website.wishlist',
            compact('wishlist')
        );
    }


    /**
     * Add / Remove Wishlist
     */
    public function toggle($id)
    {
        // Find active product
        $product = Product::where('status', 'active')
            ->findOrFail($id);

        // Get current wishlist
        $wishlist = session()->get('wishlist', []);


        // If product already exists
        // Remove it
        if (isset($wishlist[$id])) {

            unset($wishlist[$id]);

            $added = false;

            $message = 'Product removed from wishlist';

        } else {

            // Add product to wishlist
            $wishlist[$id] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image,
            ];

            $added = true;

            $message = 'Product added to wishlist';
        }


        // Save wishlist to session
        session()->put(
            'wishlist',
            $wishlist
        );


        // Return JSON
        return response()->json([
            'success' => true,
            'added' => $added,
            'message' => $message,
            'wishlistCount' => count($wishlist),
        ]);
    }
}