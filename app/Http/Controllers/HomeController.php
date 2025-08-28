<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     *
     * @return View
     */
    public function index(): View
    {
        // Get featured blog posts (we'll implement this when we create the blog system)
        $featuredPosts = [];
        
        // Get latest blog posts (placeholder for now)
        $latestPosts = [];
        
        // Get popular categories (placeholder for now)
        $popularCategories = [
            ['name' => 'Technology', 'count' => 0, 'color' => 'blue'],
            ['name' => 'Lifestyle', 'count' => 0, 'color' => 'green'],
            ['name' => 'Travel', 'count' => 0, 'color' => 'purple'],
            ['name' => 'Food', 'count' => 0, 'color' => 'yellow'],
        ];
        
        // Get blog statistics
        $stats = [
            'total_posts' => 0, // Will be updated when we create the blog post model
            'total_users' => User::count(),
            'total_comments' => 0, // Will be updated when we create the comment model
            'total_categories' => count($popularCategories),
        ];
        
        // Get recent writers/authors (users with editor or admin role)
        $recentWriters = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['editor', 'admin']);
        })->latest()->take(6)->get();

        return view('web.home', compact(
            'featuredPosts',
            'latestPosts', 
            'popularCategories',
            'stats',
            'recentWriters'
        ));
    }

    /**
     * Show the about page.
     *
     * @return View
     */
    public function about(): View
    {
        return view('web.about');
    }

    /**
     * Show the contact page.
     *
     * @return View
     */
    public function contact(): View
    {
        return view('web.contact');
    }

    /**
     * Handle contact form submission.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Here you would typically send an email or store the message
        // For now, we'll just return a success message
        
        return back()->with('success', 'Thank you for your message! We\'ll get back to you soon.');
    }
}