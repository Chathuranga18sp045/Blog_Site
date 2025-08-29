<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     *
     * @return View
     */
    public function index(): View
    {
        // Get featured blog posts (most liked or most viewed)
        $featuredPosts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->withCount(['comments', 'likes', 'bookmarks'])
            ->orderByDesc('views_count')
            ->orderByDesc('likes_count')
            ->take(6)
            ->get();
        
        // Get latest blog posts
        $latestPosts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->withCount(['comments', 'likes'])
            ->latest('published_at')
            ->take(8)
            ->get();
        
        // Get popular categories with post counts
        $popularCategories = Category::active()
            ->withCount(['activePosts as post_count'])
            ->having('post_count', '>', 0)
            ->orderByDesc('post_count')
            ->take(8)
            ->get()
            ->map(function($category, $index) {
                $colors = ['indigo', 'emerald', 'purple', 'amber', 'rose', 'teal', 'orange', 'cyan'];
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'count' => $category->post_count,
                    'color' => $colors[$index % count($colors)],
                    'description' => $category->description,
                ];
            })->toArray();

        // If no categories with posts, show default ones
        if (empty($popularCategories)) {
            $popularCategories = [
                ['name' => 'Technology', 'slug' => 'technology', 'count' => 0, 'color' => 'indigo'],
                ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'count' => 0, 'color' => 'emerald'],
                ['name' => 'Travel', 'slug' => 'travel', 'count' => 0, 'color' => 'purple'],
                ['name' => 'Food', 'slug' => 'food', 'count' => 0, 'color' => 'amber'],
            ];
        }
        
        // Get blog statistics
        $stats = [
            'total_posts' => Post::published()->count(),
            'total_users' => User::count(),
            'total_comments' => Comment::approved()->count(),
            'total_categories' => Category::active()->count(),
            'total_likes' => Like::count(),
        ];
        
        // Get recent writers/authors (users with editor role only, exclude admins)
        $recentWriters = User::whereHas('roles', function($query) {
                $query->where('name', 'editor'); // Only editors, not admins
            })
            ->has('posts') // Only users who have written posts
            ->withCount(['posts as published_posts_count' => function($query) {
                $query->where('status', 'published');
            }])
            ->having('published_posts_count', '>', 0)
            ->latest()
            ->take(6)
            ->get();

        // Get trending posts (posts with most engagement in last 30 days)
        $trendingPosts = Post::published()
            ->with(['author', 'category'])
            ->withCount(['comments', 'likes'])
            ->where('created_at', '>=', now()->subDays(30))
            ->orderByDesc('views_count')
            ->orderByDesc('likes_count')
            ->take(4)
            ->get();

        return view('web.home', compact(
            'featuredPosts',
            'latestPosts', 
            'popularCategories',
            'stats',
            'recentWriters',
            'trendingPosts'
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