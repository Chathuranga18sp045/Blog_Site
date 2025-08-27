<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class UserAuthController extends Controller
{
    /**
     * Handle post-login redirection based on user roles
     */
    public function redirectAfterLogin(): RedirectResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user has admin role
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        
        // Check if user has editor role
        if ($user->hasRole('editor')) {
            return redirect()->route('editor.dashboard');
        }
        
        // Default redirect for readers or users without specific roles
        return redirect()->route('user.dashboard');
    }

    /**
     * Show admin dashboard
     */
    public function adminDashboard()
    {
        // Check if user has admin role
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Access denied. Admin role required.');
        }

        $totalUsers = \App\Models\User::count();
        $totalPosts = 0; // We'll update this when we create blog posts
        $totalComments = 0; // We'll update this when we create comments
        $recentUsers = \App\Models\User::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalPosts', 'totalComments', 'recentUsers'));
    }

    /**
     * Show editor dashboard
     */
    public function editorDashboard()
    {
        // Check if user has editor or admin role
        if (!Auth::user()->hasAnyRole(['editor', 'admin'])) {
            abort(403, 'Access denied. Editor role required.');
        }

        $userPosts = 0; // We'll update this when we create blog posts
        $totalViews = 0; // We'll update this when we implement views tracking
        
        return view('editor.dashboard', compact('userPosts', 'totalViews'));
    }

    /**
     * Show user dashboard
     */
    public function userDashboard()
    {
        $savedPosts = 0; // We'll update this when we implement saved posts
        $likedPosts = 0; // We'll update this when we implement likes
        $comments = 0; // We'll update this when we implement comments
        
        return view('user.dashboard', compact('savedPosts', 'likedPosts', 'comments'));
    }
}