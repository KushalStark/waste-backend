<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;   //<--- REQUIRED!!!
use Illuminate\Support\Facades\Storage;
use App\Models\Order;



class AuthController extends Controller
{
    public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8',
        'role' => 'required|in:client,vendor',
        'profile_photo' => 'nullable|image|max:4096'
    ]);

    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $user->role = $request->role;

    if ($request->hasFile('profile_photo')) {
        $path = $request->file('profile_photo')->store('profile_photos', 'public');
        $user->profile_photo_path = $path;
    }

    $user->save();

    return response()->json([
        'message' => 'User registered successfully',
        'user' => $user,
        'profile_photo_url' => $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) : null
    ]);
}




public function updateProfile(Request $request)
{
    $user = $request->user();

    $request->validate([
        'name'   => 'required|string|max:255',
        'email'  => 'required|email|unique:users,email,' . $user->id,
        'phone'  => 'nullable|string|max:30',
        'company_name' => 'nullable|string|max:255',
        'address' => 'nullable|string|max:500',
        'password' => 'nullable|min:8|confirmed',
        'profile_photo' => 'nullable|image|max:2048',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->company_name = $request->company_name;
    $user->address = $request->address;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    if ($request->hasFile('profile_photo')) {
        // delete old if exists
        if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $path = $request->file('profile_photo')->store('profile_photos', 'public');
        $user->profile_photo_path = $path;
    }

    $user->save();

    return response()->json([
        'message' => 'Profile updated successfully',
        'user'    => $user,
    ]);
}
public function uploadPhoto(Request $request)
{
    $user = $request->user();

    $request->validate([
        'profile_photo' => 'required|image|max:4096',
    ]);

    // delete old
    if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
        Storage::disk('public')->delete($user->profile_photo_path);
    }

    // save new
    $path = $request->file('profile_photo')->store('profile_photos', 'public');
    $user->profile_photo_path = $path;
    $user->save();

    return response()->json([
        'message' => 'Photo updated',
        'user' => $user,
        'profile_photo_url' => asset('storage/'.$path)
    ]);
}







public function login(Request $request) {
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'role' => $user->role,
        'user' => $user
    ]);
        
}

public function vendorOrders(Request $request)
{
    return response()->json([
        'orders' => Order::where('vendor_id', $request->user()->id)->get()
    ]);
}







    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
    