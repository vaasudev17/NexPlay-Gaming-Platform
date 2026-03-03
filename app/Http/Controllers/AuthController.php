<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\JoinRequest;

class AuthController extends Controller
{
    /* =======================
       SHOW LOGIN
    ======================= */
    public function showLogin()
    {
        return view('login');
    }

    /* =======================
       HANDLE LOGIN (ADMIN + USER)
    ======================= */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = DB::table('users')->where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Invalid email or password');
        }

        // check password (hashed)
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password');
        }

        // Clear existing session to prevent role overlap
        session()->flush();

        // ADMIN LOGIN
        if ($user->role === 'admin') {
            session([
                'admin_id' => $user->id,
                'admin_name' => $user->name,
                'role' => 'admin'
            ]);

            return redirect(url('/admin/dashboard'));
        }

        // USER LOGIN
        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => 'user'
        ]);

        return redirect()->route('dashboard');
    }



    /* =======================
       USER DASHBOARD
    ======================= */
    public function dashboard()
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $userId = session('user_id');
        $scores = DB::table('scores')
            ->where('user_id', $userId)
            ->whereNull('tournament_id')
            ->get();

        $notifications = \App\Models\Notification::where('type', 'public')
            ->orWhere(function ($query) use ($userId) {
                $query->where('type', 'private')
                    ->where('user_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $joinRequest = \App\Models\JoinRequest::where('user_id', $userId)->first();

        return view('dashboard', compact('scores', 'notifications', 'joinRequest'));
    }

    /* =======================
       REGISTER
    ======================= */
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('login')->with('success', 'Registration successful');
    }

    /* =======================
       JOIN REQUEST
    ======================= */
    public function sendJoinRequest()
    {
        $userId = session('user_id');

        $exists = JoinRequest::where('user_id', $userId)->first();
        if ($exists) {
            return back()->with('status', 'Request already sent');
        }

        JoinRequest::create([
            'user_id' => $userId,
            'status' => 'pending'
        ]);

        return back()->with('status', 'Request sent');
    }

    /* =======================
       LOGOUT
    ======================= */
    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
