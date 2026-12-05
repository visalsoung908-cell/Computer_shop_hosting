<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
  
   public function index()
{
    $customers = User::latest()->paginate(10);

    return view('admin.customers.index', compact('customers'));
}

   
    public function create()
    {
        return view('admin.customers.create');
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,deactivated',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'status' => $request->status,
            'role' => 'user',
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer created successfully.');
    }

   
    public function show(User $customer)
    {
        return view('admin.customers.show', compact('customer'));
    }

    
    public function edit(User $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

   
    public function update(Request $request, User $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $customer->id,
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone,' . $customer->id,
            'status' => 'required|in:active,deactivated',
        ]);

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer.
     */
    

public function destroy(User $customer)
{
    // Check whether the customer has orders
    if ($customer->orders()->exists()) {
        $customer->update([
            'status' => 'deactivated',
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with(
                'success',
                'This customer has existing orders, so the account has been deactivated instead of deleted.'
            );
    }

    // Delete customer if they have no orders
    $customer->delete();

    return redirect()
        ->route('admin.customers.index')
        ->with('success', 'Customer deleted successfully.');
}


}