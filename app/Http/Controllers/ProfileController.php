<?php

namespace App\Http\Controllers;

use App\Model\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show user profile
     */
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        return view('website.profile.index', compact('user'));
    }

    /**
     * Show edit profile page
     */
    public function edit()
    {
        $user = User::findOrFail(Auth::id());

        return view('website.profile.edit', compact('user'));
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],

            'address' => [
                'required',
                'string',
                'max:500',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // =========================
        // Basic Information
        // =========================

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;

        // =========================
        // Profile Image
        // =========================

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                $user->image &&
                Storage::disk('public')->exists($user->image)
            ) {
                Storage::disk('public')->delete($user->image);
            }

            // Store new image
            $imagePath = $request
                ->file('image')
                ->store('profile-images', 'public');

            $user->image = $imagePath;
        }

        // =========================
        // Password
        // =========================

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // =========================
        // Save
        // =========================

        $user->save();

        return redirect()
            ->route('website.profile.index')
            ->with('success', 'Profile updated successfully!');
    }
}