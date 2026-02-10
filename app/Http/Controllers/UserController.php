<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function index()
    {
        $users = User::all();
        return inertia('User/All', [
            'users' => $users
        ]);
    }

    public function add()
    {
        return inertia('User/Add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'avatar' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $request->file('avatar')->store('avatar-foto', 'public');
        $filename = $request->file('avatar')->getClientOriginalName();

        User::create([
            'name' => $validated['fullname'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'avatar' => $filename
        ]);

        return to_route('user');
    }
}
