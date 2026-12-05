<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Model\Category;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $category = Category::all();

    $totalCategories = Category::count();

    $activeCategories = Category::where('status', 'active')->count();

    $deactiveCategories = Category::where('status', 'deactive')->count();

    return view('Admin.categories.index', compact(
        'category',
        'totalCategories',
        'activeCategories',
        'deactiveCategories'
    ));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate=$request->validate([
        'name'=>'required|string|max:255',
        'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:500',
         'description'=>'nullable|string',
         'status'=>'required|in:active,deactive',
        ]);
        if($request->hasFile('image')){
            $validate['image']=$request->file('image')->store('categories','public');

        }
         Category::create($validate);
         return redirect()->route('admin.categories.index')->with('Sucesss','Category created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category=Category::findorFail($id);
        return view ('admin.categories.edit',compact('category'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $category=Category::findOrFail($id);
       $validate=$request->validate([
        'name'=>'required|string|max:255',
        'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:480',
         'description'=>'nullable|string',
         'status'=>'required|in:active,deactive',

       ]);
        if($request->hasFile('image')){
            $validate['image']=$request->file('image')->store('categories','public');

        }
        $category->update($validate);
        return redirect()->route('admin.categories.index')->with('success','Category Update Sucesss');

    }

    /**
     * Remove the specified resource from storage.
     */
    
public function destroy(string $id)
{
    $category = Category::findOrFail($id);

    // Check whether this category has products
    if ($category->products()->exists()) {
        $category->update([
            'status' => 'deactive',
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'This category has related products, so it was deactivated instead of deleted.'
            );
    }

    // Delete category if no products exist
    $category->delete();

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category deleted successfully.');
}

}
