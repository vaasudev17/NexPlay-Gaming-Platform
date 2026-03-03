<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('');
    }

    public function store(Request $request)
    {
        dd('REGISTER CONTROLLER IS HIT');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:registrations',
            'password' => 'required|min:6|confirmed',
        ]);

        // ✅ INSERT INTO registrations TABLE
        Registration::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Registration successful');
    }
}
