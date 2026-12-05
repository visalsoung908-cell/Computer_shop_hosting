<?php

namespace App\Http\Controllers;

use App\Model\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilesController extends Controller
{
    /**
     * Show Admin Profile
     */
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        return view('Admin.profiles.index', compact('user'));
    }


    /**
     * Update Admin Profile
     */
    public function update(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get Current User
        |--------------------------------------------------------------------------
        */

        $user = User::findOrFail(Auth::id());


        /*
        |--------------------------------------------------------------------------
        | Validate Request
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                // Allow current user's email
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'phone' => [
                'required',
                'string',
                'max:20',

                // Allow current user's phone
                Rule::unique('users', 'phone')
                    ->ignore($user->id),
            ],

            'address' => [
                'nullable',
                'string',
                'max:500',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Update Basic Information
        |--------------------------------------------------------------------------
        */

        $user->name = $validated['name'];

        $user->email = $validated['email'];

        $user->phone = $validated['phone'];

        $user->address = $validated['address'] ?? null;


        /*
        |--------------------------------------------------------------------------
        | Update Profile Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            /*
            | Delete Old Image
            */

            if (
                !empty($user->image) &&
                Storage::disk('public')->exists($user->image)
            ) {
                Storage::disk('public')->delete($user->image);
            }


            /*
            | Upload New Image
            */

            $imagePath = $request
                ->file('image')
                ->store('profile-images', 'public');


            /*
            | Save Image Path
            */

            $user->image = $imagePath;
        }


        /*
        |--------------------------------------------------------------------------
        | Save User
        |--------------------------------------------------------------------------
        */

        $user->save();


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.profiles.index')
            ->with(
                'success',
                'Profile updated successfully.'
            );
    }
}
