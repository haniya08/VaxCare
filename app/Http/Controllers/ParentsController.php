<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Parents;

class ParentsController extends Controller
{
    // ADMIN: Display all parents
    public function index()
    {
        $parents = Parents::with(['user', 'children'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'parent');
            })
            ->latest()
            ->get();

        $parentsCount = $parents->count();

        $childrenCount = $parents->sum(function ($parent) {
            return $parent->children->count();
        });

        return view('admin.parents', compact(
            'parents',
            'parentsCount',
            'childrenCount'
        ));
    }

    // PARENT: Display edit profile page
    public function editProfile()
    {
        $parent = Auth::user()->parents;

        return view('parent.profile', compact('parent'));
    }

    // PARENT: Update personal information and profile image
    public function updateProfile(Request $request)
    {
        $parent = Auth::user()->parents;
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        $parent->phone = $request->phone;
        $parent->address = $request->address;

        if ($request->hasFile('profile_image')) {

            if ($parent->profile_image) {
                Storage::disk('public')->delete($parent->profile_image);
            }

            $parent->profile_image = $request->file('profile_image')
                ->store('parent-profiles', 'public');
        }

        $parent->save();

        return redirect('/parent/profile')
            ->with('success', 'Your profile has been updated successfully.');
    }

    // PARENT: Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.'
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('password_success', 'Your password has been changed successfully.');
    }
}
