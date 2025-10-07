<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Return dashboard based on user role
        switch ($user->role) {
            case 'farmer':
                return view('farmers.dashboard');
            case 'buyer':
                return view('buyers.dashboard');
            case 'admin':
                return view('admin.dashboard');
            default:
                return view('dashboard.index');
        }
    }

    public function profile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);
        
        // Update user using DB facade to avoid linter issues
        DB::table('users')->where('id', $user->id)->update($validatedData);
        
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}