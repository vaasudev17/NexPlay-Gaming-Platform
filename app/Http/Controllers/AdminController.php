<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\JoinRequest;

class AdminController extends Controller
{
    // -------------------
    // ADMIN LOGIN
    // -------------------
    public function login(Request $request)
    {
        $admin = DB::table('users')
            ->where('email', $request->email)
            ->where('role', 'admin')
            ->first();

        if ($admin && password_verify($request->password, $admin->password)) {
            session([
                'admin_id' => $admin->id,
                'admin_name' => $admin->name
            ]);

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Invalid admin credentials');
    }

    // -------------------
    // ADMIN DASHBOARD
    // -------------------
    public function dashboard()
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $notifications = \App\Models\Notification::whereIn('type', ['admin', 'public'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $pendingCount = JoinRequest::where('status', 'pending')->count();
        $pendingTournamentsCount = \App\Models\Tournament::where('status', 'pending')->count();

        return view('admin.dashboard', compact('notifications', 'pendingCount', 'pendingTournamentsCount'));
    }

    // -------------------
    // VIEW USER JOIN REQUESTS
    // -------------------
    public function requests()
    {
        $requests = JoinRequest::with('user')
            ->where('status', 'pending')
            ->get();

        return view('admin.requests', compact('requests'));
    }

    // -------------------
    // APPROVE USER REQUEST
    // -------------------
    public function approve($id)
    {
        $request = JoinRequest::findOrFail($id);
        $request->status = 'approved';
        $request->save();

        return back()->with('success', 'User approved successfully');
    }

    // -------------------
    // DISMISS USER REQUEST
    // -------------------
    public function dismiss($id)
    {
        $request = JoinRequest::findOrFail($id);
        $request->delete();

        return back()->with('success', 'Request dismissed successfully');
    }

    // -------------------
    // VIEW ALL USERS
    // -------------------
    public function users()
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        // Get all users except admins
        $users = \App\Models\User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get scores for each user
        foreach ($users as $user) {
            $user->scores = \App\Models\Score::where('user_id', $user->id)->get();
        }

        return view('admin.users', compact('users'));
    }

    // -------------------
    // DELETE USER
    // -------------------
    public function deleteUser($id)
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $user = \App\Models\User::findOrFail($id);

        // Delete associated records to maintain integrity
        \App\Models\Score::where('user_id', $user->id)->delete();
        \App\Models\JoinRequest::where('user_id', $user->id)->delete();

        $user->delete();

        return back()->with('success', 'User and all associated data removed successfully');
    }

    // -------------------
    // VIEW ALL GAMES (ADMIN)
    // -------------------
    public function games()
    {
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        $games = [
            [
                'title' => 'Crossy Road',
                'description' => 'Endless arcade game where you cross busy roads and rivers.',
                'image' => '/img/crossy-road-logo.png',
                'status' => 'Active'
            ],
            [
                'title' => 'Block Fall',
                'description' => 'Physics-based puzzle game where you stack blocks to reach new heights.',
                'image' => '/img/block-fall-logo.png',
                'status' => 'Active'
            ],
            [
                'title' => 'Flappy Bird',
                'description' => 'Classic side-scroller where you navigate through pipes.',
                'image' => '/img/flappy-bird-logo.png',
                'status' => 'Active'
            ]
        ];

        return view('admin.games', compact('games'));
    }
}
