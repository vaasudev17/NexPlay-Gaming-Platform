<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // 🔍 SELECT FROM registrations TABLE
        $user = Registration::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password');
        }

        // Manual session
        session(['reg_user_id' => $user->id]);

        return redirect('/userpage');
    }

    public function logout()
    {
        session()->forget('reg_user_id');
        return redirect('/login');
    }
}
