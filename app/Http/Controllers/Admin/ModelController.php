<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Models;
use App\Model\Brand;

use Illuminate\Http\Request;

class ModelController extends Controller
{
   
    public function index()
    {
        $models = Models::with('brand')->latest()->get();
        $modelCount=Models::Count();
        $modelActive=Models::where('status','active')->count();
        $modelDactive=Models::where('status','deactive')->count();
        return view('admin.models.index', compact('models','modelCount','modelActive','modelDactive'));
    }

    public function create()
    {
        $brands = Brand::all();

        return view('admin.models.create', compact('brands'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
            'release_year' => 'nullable|integer',
            'status' => 'required|in:active,deactive',
        ]);

        Models::create([
            'brand_id' => $request->brand_id,
            'name' => $request->name,
            'release_year' => $request->release_year,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Model created successfully.');
    }

   
    public function edit($id)
    {
        $model = Models::findOrFail($id);
        $brands = Brand::all();

        return view('admin.models.edit', compact('model', 'brands'));
    }

   
    public function update(Request $request, $id)
    {
        $model = Models::findOrFail($id);

        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
            'release_year' => 'nullable|integer',
            'status' => 'required|in:active,deactive',
        ]);

        $model->update([
            'brand_id' => $request->brand_id,
            'name' => $request->name,
            'release_year' => $request->release_year,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Model updated successfully.');
    }


    public function destroy($id)
{
    $model = Models::findOrFail($id);

    // ពិនិត្យថា Model នេះមាន Product ដែរឬទេ
    if ($model->products()->exists()) {
        $model->update([
            'status' => 'deactive',
        ]);

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'This model has related products, so it was deactivated instead of deleted.');
    }

    // បើគ្មាន Product ទេ អនុញ្ញាតឱ្យលុប
    $model->delete();

    return redirect()
        ->route('admin.models.index')
        ->with('success', 'Model deleted successfully.');
}
}