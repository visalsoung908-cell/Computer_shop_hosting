<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\DeliveryMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeliveryMethodController extends Controller
{
    /**
     * Display all delivery methods.
     */
    public function index()
    {
        $deliveryMethods = DeliveryMethod::latest()
            ->paginate(10);

        return view(
            'admin.delivery_methods.index',
            compact('deliveryMethods')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.delivery_methods.create');
    }

    /**
     * Store a new delivery method.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:delivery_methods,name',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        DeliveryMethod::create($validated);

        return redirect()
            ->route('admin.delivery-methods.index')
            ->with('success', 'Delivery method created successfully.');
    }

    /**
     * Display a specific delivery method.
     */
    public function show(DeliveryMethod $deliveryMethod)
    {
        return view(
            'admin.delivery_methods.show',
            compact('deliveryMethod')
        );
    }

    /**
     * Show edit form.
     */
    public function edit(DeliveryMethod $deliveryMethod)
    {
        return view(
            'admin.delivery_methods.edit',
            compact('deliveryMethod')
        );
    }

    /**
     * Update a delivery method.
     */
    public function update(
        Request $request,
        DeliveryMethod $deliveryMethod
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('delivery_methods', 'name')
                    ->ignore($deliveryMethod->id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        $deliveryMethod->update($validated);

        return redirect()
            ->route('admin.delivery-methods.index')
            ->with('success', 'Delivery method updated successfully.');
    }

    /**
     * Deactivate a delivery method.
     */

    public function destroy(DeliveryMethod $deliveryMethod)
    {
        $deliveryMethod->delete();

        return redirect()
            ->route('admin.delivery-methods.index')
            ->with('success', 'Delivery method deleted successfully.');
    }
}
