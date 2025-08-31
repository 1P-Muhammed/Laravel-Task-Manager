<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Profile $profile)
    {
        return response()->json(['Profiles', $profile], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfileRequest $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validated();

        // Add the user_id to the validated data
        $validatedData['user_id'] = Auth::user()->id;

        // Handle the image upload if the request contains a file
        if ($request->hasFile('image')) {
            // Generate a unique name for the image
            // $imageName = time() . '.' . $request->file('image')->getClientOriginalExtension();

            // // Move the uploaded image to the desired location (public/images folder)
            // $request->file('image')->move(public_path('images'), $imageName);

            // // Store the image path in the validated data
            // $validatedData['image'] = 'images/' . $imageName;

            $imageName = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imageName;
        }

        // Create the profile using the validated data
        $profile = Profile::create($validatedData);

        // Return the success response with the profile data
        return response()->json([
            'Message' => 'Profile created successfully',
            'Profile' => $profile  // Fix: This should be 'Profile' => $profile instead of 'Profile', $profile
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        return response()->json(['Profile', $profile],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileRequest $request, Profile $profile)
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = Auth::user()->id;
        if ($profile->user_id != Auth::user()->id)   //Authorization
        {
            return response()->json([
                'error' => 'Unauthorized'
            ]);
        }
        if ($request->hasFile('image')) {
            $imageName = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imageName;
        }
        $profile->update($validatedData);
        return response()->json(['Profile', $profile],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        $profile->delete();
        return response()->json([
            'Message' => 'Profile deleted successfully.'
        ],200);
    }
}