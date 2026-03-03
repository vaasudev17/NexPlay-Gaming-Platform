<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        // Require at least user or admin session
        if (!session()->has('user_id') && !session()->has('admin_id')) {
            return redirect('/login');
        }

        $query = Notification::query();

        if (session()->has('admin_id')) {
            $query->whereIn('type', ['admin', 'public']);
        } else {
            $userId = session('user_id');
            $query->where('type', 'public')
                ->orWhere(function ($q) use ($userId) {
                    $q->where('type', 'private')
                        ->where('user_id', $userId);
                });
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('notifications.index', compact('notifications'));
    }
}
