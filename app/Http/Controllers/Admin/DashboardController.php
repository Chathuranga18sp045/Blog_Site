<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Bookmark;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index(Request $request)
    {
        // Get user role-based data
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');
        
        // Basic statistics
        $stats = $this->getBasicStats($isAdmin, $user->id);
        
        // Recent activity
        $recentPosts = $this->getRecentPosts($isAdmin, $user->id);
        $recentComments = $this->getRecentComments($isAdmin);
        
        // Analytics data
        $analyticsData = $this->getAnalyticsData($isAdmin, $user->id);
        
        // Popular content
        $popularPosts = $this->getPopularPosts($isAdmin, $user->id);
        
        // Pending actions (admin only)
        $pendingActions = $isAdmin ? $this->getPendingActions() : null;
        
        return view('admin.dashboard.index', compact(
            'stats',
            'recentPosts',
            'recentComments',
            'analyticsData',
            'popularPosts',
            'pendingActions',
            'isAdmin'
        ));
    }

    /**
     * Get basic statistics
     */
    private function getBasicStats($isAdmin, $userId)
    {
        $postsQuery = $isAdmin ? Post::query() : Post::where('user_id', $userId);
        
        $stats = [
            // Post statistics
            'total_posts' => $postsQuery->count(),
            'published_posts' => $postsQuery->where('status', 'published')->count(),
            'draft_posts' => $postsQuery->where('status', 'draft')->count(),
            'archived_posts' => $postsQuery->where('status', 'archived')->count(),
            
            // View statistics
            'total_views' => $postsQuery->sum('views_count'),
            'total_likes' => Like::whereIn('post_id', $postsQuery->pluck('id'))->count(),
            'total_bookmarks' => Bookmark::whereIn('post_id', $postsQuery->pluck('id'))->count(),
            
            // Comments
            'total_comments' => Comment::whereIn('post_id', $postsQuery->pluck('id'))->count(),
            'pending_comments' => Comment::whereIn('post_id', $postsQuery->pluck('id'))->where('is_approved', false)->count(),
        ];

        // Admin-only stats
        if ($isAdmin) {
            $stats = array_merge($stats, [
                'total_users' => User::count(),
                'total_categories' => Category::count(),
                'total_tags' => Tag::count(),
                'active_categories' => Category::where('is_active', true)->count(),
                'active_tags' => Tag::where('is_active', true)->count(),
                'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),
            ]);
        }

        // Calculate growth percentages
        $stats = $this->calculateGrowthRates($stats, $isAdmin, $userId);
        
        return $stats;
    }

    /**
     * Calculate growth rates compared to previous period
     */
    private function calculateGrowthRates($stats, $isAdmin, $userId)
    {
        $postsQuery = $isAdmin ? Post::query() : Post::where('user_id', $userId);
        
        // Posts growth (last 30 days vs previous 30 days)
        $currentPeriodPosts = $postsQuery->where('created_at', '>=', now()->subDays(30))->count();
        $previousPeriodPosts = $postsQuery->whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])->count();
        $stats['posts_growth'] = $this->calculatePercentageChange($previousPeriodPosts, $currentPeriodPosts);
        
        // Views growth (last 30 days vs previous 30 days)
        // For views, we'll use a simple calculation based on recent posts
        $currentPeriodViews = $postsQuery->where('created_at', '>=', now()->subDays(30))->sum('views_count');
        $previousPeriodViews = $postsQuery->whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])->sum('views_count');
        $stats['views_growth'] = $this->calculatePercentageChange($previousPeriodViews, $currentPeriodViews);
        
        return $stats;
    }

    /**
     * Calculate percentage change
     */
    private function calculatePercentageChange($old, $new)
    {
        if ($old == 0) {
            return $new > 0 ? 100 : 0;
        }
        return round((($new - $old) / $old) * 100, 1);
    }

    /**
     * Get recent posts
     */
    private function getRecentPosts($isAdmin, $userId)
    {
        $query = Post::with(['author', 'category'])
            ->withCount(['comments', 'likes', 'bookmarks'])
            ->latest()
            ->limit(10);

        if (!$isAdmin) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }

    /**
     * Get recent comments
     */
    private function getRecentComments($isAdmin)
    {
        $query = Comment::with(['user', 'post'])
            ->latest()
            ->limit(10);

        if (!$isAdmin) {
            // For non-admins, only show comments on their posts
            $query->whereHas('post', function($q) {
                $q->where('user_id', auth()->id());
            });
        }

        return $query->get();
    }

    /**
     * Get analytics data for charts
     */
    private function getAnalyticsData($isAdmin, $userId)
    {
        $postsQuery = $isAdmin ? Post::query() : Post::where('user_id', $userId);
        
        // Posts created over last 12 months
        $postsOverTime = $postsQuery
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Views over time (last 30 days)
        $viewsOverTime = $postsQuery
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(views_count) as views')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Posts by status
        $postsByStatus = $postsQuery
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        // Posts by category (top 10)
        $postsByCategory = $postsQuery
            ->select('categories.name', DB::raw('COUNT(posts.id) as count'))
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return [
            'posts_over_time' => $postsOverTime,
            'views_over_time' => $viewsOverTime,
            'posts_by_status' => $postsByStatus,
            'posts_by_category' => $postsByCategory,
        ];
    }

    /**
     * Get popular posts
     */
    private function getPopularPosts($isAdmin, $userId)
    {
        $query = Post::with(['author', 'category'])
            ->withCount(['comments', 'likes', 'bookmarks'])
            ->where('status', 'published')
            ->orderByDesc('views_count')
            ->limit(10);

        if (!$isAdmin) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }

    /**
     * Get pending actions (admin only)
     */
    private function getPendingActions()
    {
        return [
            'pending_comments' => Comment::where('is_approved', false)->count(),
            'draft_posts' => Post::where('status', 'draft')->count(),
            'inactive_categories' => Category::where('is_active', false)->count(),
            'inactive_tags' => Tag::where('is_active', false)->count(),
        ];
    }

    /**
     * Get quick stats for AJAX requests
     */
    public function getQuickStats(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');
        
        $stats = $this->getBasicStats($isAdmin, $user->id);
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Get chart data for AJAX requests
     */
    public function getChartData(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');
        $type = $request->get('type', 'posts_over_time');
        
        $analyticsData = $this->getAnalyticsData($isAdmin, $user->id);
        
        if (!isset($analyticsData[$type])) {
            return response()->json(['success' => false, 'message' => 'Invalid chart type']);
        }
        
        return response()->json([
            'success' => true,
            'data' => $analyticsData[$type]
        ]);
    }
}