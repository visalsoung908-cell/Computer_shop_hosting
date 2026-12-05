<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brand = Brand::all();

        $count = Brand::count();

        $activeBrand = Brand::where('status', 'active')->count();

        $deactiveBrand = Brand::where('status', 'deactive')->count();

        return view(
            'admin.brands.index',
            compact(
                'brand',
                'count',
                'activeBrand',
                'deactiveBrand'
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'country' => 'nullable|string|max:255',
            'status' => 'required|in:active,deactive',
        ]);

        // Upload brand logo
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request
                ->file('logo')
                ->store('brands', 'public');
        }

        Brand::create($validated);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $brand = Brand::findOrFail($id);

        return view('admin.brands.show', compact('brand'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brand = Brand::findOrFail($id);

        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'country' => 'nullable|string|max:255',
            'status' => 'required|in:active,deactive',
        ]);

        // Replace logo only if a new one was uploaded
        if ($request->hasFile('logo')) {
            $newLogo = $request
                ->file('logo')
                ->store('brands', 'public');

            // Delete old logo after storing the new one
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }

            $validated['logo'] = $newLogo;
        }

        $brand->update($validated);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | CHECK RELATED PRODUCTS
        |--------------------------------------------------------------------------
        |
        | If this brand has products, deactivate it instead of deleting it.
        | This preserves products and historical order data.
        |
        */

        if ($brand->products()->exists()) {
            $brand->update([
                'status' => 'deactive',
            ]);

            return redirect()
                ->route('admin.brands.index')
                ->with(
                    'success',
                    'This brand has related products, so it was deactivated instead of deleted.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DELETE LOGO AND BRAND
        |--------------------------------------------------------------------------
        */

        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand deleted successfully.');
    }
}
