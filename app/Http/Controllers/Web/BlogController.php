<?php

namespace App\Http\Controllers\Web;

use App\Models\Tag;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Models\Bookmark;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Mail\NewCommentNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class BlogController extends Controller
{

    /**
     * Admin email for notifications
     */
    private $adminEmail = 'chathurangamalik1997@gmail.com';

    /**
     * Display blog homepage
     */
    public function index(Request $request)
    {
        $query = Post::with(['author', 'category', 'tags'])
            ->withCount(['comments' => function($q) {
                $q->approved();
            }, 'likes', 'bookmarks'])
            ->published();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhereHas('author', function($authorQuery) use ($search) {
                      $authorQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Tag filter
        if ($request->filled('tag')) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        // Sort options
        switch ($request->get('sort', 'latest')) {
            case 'oldest':
                $query->oldest('published_at');
                break;
            case 'popular':
                $query->popular();
                break;
            case 'most_liked':
                $query->withCount('likes')->orderByDesc('likes_count');
                break;
            case 'most_commented':
                $query->withCount(['comments' => function($q) {
                    $q->approved();
                }])->orderByDesc('comments_count');
                break;
            default:
                $query->recent();
        }

        $posts = $query->paginate(12)->appends($request->all());

        // Featured posts (top 3 most viewed recent posts)
        $featuredPosts = Post::published()
            ->with(['author', 'category'])
            ->where('published_at', '>=', now()->subDays(30))
            ->orderByDesc('views_count')
            ->limit(3)
            ->get();

        // Get categories and tags for filters
        $categories = Category::active()
            ->withCount('activePosts')
            ->orderBy('name')
            ->get();

        $popularTags = Tag::active()
            ->withCount('activePosts')
            ->orderByDesc('active_posts_count')
            ->limit(20)
            ->get();

        // Recent posts for sidebar
        $recentPosts = Post::published()
            ->with(['author', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->limit(5)
            ->get();

        return view('web.blog.index', compact(
            'posts',
            'featuredPosts',
            'categories',
            'popularTags',
            'recentPosts'
        ));
    }

    /**
     * Display individual post
     */
    public function show(Post $post)
    {
        // Check if post is published (unless user is the author or admin)
        if ($post->status !== 'published') {
            if (!auth()->check() || 
                (!auth()->user()->hasRole('admin') && auth()->id() !== $post->user_id)) {
                abort(404);
            }
        }

        // Increment view count
        $post->incrementViews();

        // Load relationships with improved comment query
        $post->load([
            'author',
            'category',
            'tags',
            'comments' => function($query) {
                $query->with(['user', 'replies' => function($q) {
                    // Show approved replies, plus pending replies if user is the author
                    if (auth()->check()) {
                        $q->where(function($subQ) {
                            $subQ->where('is_approved', true)
                                ->orWhere('user_id', auth()->id());
                        });
                    } else {
                        $q->approved();
                    }
                    $q->with('user')->oldest();
                }])
                ->whereNull('parent_id');
                
                // Show approved comments plus user's own pending comments
                if (auth()->check()) {
                    $query->where(function($q) {
                        $q->where('is_approved', true)
                          ->orWhere('user_id', auth()->id());
                    });
                } else {
                    $query->approved();
                }
                
                $query->oldest();
            }
        ]);

        // Check if user has liked/bookmarked this post
        $userInteractions = [];
        if (auth()->check()) {
            $userInteractions = [
                'liked' => $post->isLikedBy(auth()->user()),
                'bookmarked' => $post->isBookmarkedBy(auth()->user()),
            ];
        }

        // Related posts
        $relatedPosts = Post::published()
            ->with(['author', 'category'])
            ->where('id', '!=', $post->id)
            ->where(function($query) use ($post) {
                $query->where('category_id', $post->category_id)
                      ->orWhereHas('tags', function($q) use ($post) {
                          $q->whereIn('tags.id', $post->tags->pluck('id'));
                      });
            })
            ->orderByDesc('views_count')
            ->limit(4)
            ->get();

        // Popular posts for sidebar
        $popularPosts = Post::published()
            ->with(['author', 'category'])
            ->where('id', '!=', $post->id)
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        return view('web.blog.show', compact(
            'post',
            'userInteractions',
            'relatedPosts',
            'popularPosts'
        ));
    }

    /**
     * Display posts by category
     */
    public function category(Category $category)
    {
        $posts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->withCount(['comments' => function($q) {
                $q->approved();
            }, 'likes', 'bookmarks'])
            ->where('category_id', $category->id)
            ->recent()
            ->paginate(12);

        return view('web.blog.category', compact('category', 'posts'));
    }

    /**
     * Display posts by tag
     */
    public function tag(Tag $tag)
    {
        $posts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->withCount(['comments' => function($q) {
                $q->approved();
            }, 'likes', 'bookmarks'])
            ->whereHas('tags', function($query) use ($tag) {
                $query->where('tags.id', $tag->id);
            })
            ->recent()
            ->paginate(12);

        return view('web.blog.tag', compact('tag', 'posts'));
    }

    /**
     * Display posts by author
     */
    public function author($authorId)
    {
        $author = User::findOrFail($authorId);
        
        $posts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->withCount(['comments' => function($q) {
                $q->approved();
            }, 'likes', 'bookmarks'])
            ->where('user_id', $author->id)
            ->recent()
            ->paginate(12);

        // Author stats
        $authorStats = [
            'total_posts' => $author->publishedPosts()->count(),
            'total_views' => $author->posts()->sum('views_count'),
            'total_likes' => Like::whereIn('post_id', $author->posts()->pluck('id'))->count(),
            'total_comments' => Comment::approved()->whereIn('post_id', $author->posts()->pluck('id'))->count(),
        ];

        return view('web.blog.author', compact('author', 'posts', 'authorStats'));
    }

    /**
     * Search posts
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return redirect()->route('blog.index');
        }

        $posts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->withCount(['comments' => function($q) {
                $q->approved();
            }, 'likes', 'bookmarks'])
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhereHas('author', function($authorQuery) use ($query) {
                      $authorQuery->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('tags', function($tagQuery) use ($query) {
                      $tagQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->recent()
            ->paginate(12)
            ->appends(['q' => $query]);

        return view('web.blog.search', compact('posts', 'query'));
    }

    /**
     * Store a new comment
     */
    public function storeComment(Request $request, Post $post)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to comment.');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        // Check if parent comment exists and belongs to this post
        if ($request->parent_id) {
            $parentComment = Comment::where('id', $request->parent_id)
                ->where('post_id', $post->id)
                ->firstOrFail();
        }

        $comment = Comment::create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'parent_id' => $request->parent_id,
            'is_approved' => false, // Comments need approval
        ]);

        // Load the comment with its relationships for email
        $comment->load(['user', 'post.author', 'post.category']);

        // Send email notification to admin
        $this->sendNewCommentNotification($comment);

        return redirect()->back()
            ->with('success', 'Your comment has been submitted successfully and is awaiting approval.');
    }

    /**
     * Toggle like on a post
     */
    public function toggleLike(Post $post)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $liked = Like::toggleLike($post->id, auth()->id());
        $likesCount = $post->likes()->count();

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $likesCount,
            'message' => $liked ? 'Post liked!' : 'Post unliked!'
        ]);
    }

    /**
     * Toggle bookmark on a post
     */
    // public function toggleBookmark(Post $post)
    // {
    //     if (!auth()->check()) {
    //         return response()->json(['error' => 'Authentication required'], 401);
    //     }

    //     $bookmarked = Bookmark::toggleBookmark($post->id, auth()->id());
    //     $bookmarksCount = $post->bookmarks()->count();

    //     return response()->json([
    //         'success' => true,
    //         'bookmarked' => $bookmarked,
    //         'bookmarks_count' => $bookmarksCount,
    //         'message' => $bookmarked ? 'Post bookmarked!' : 'Bookmark removed!'
    //     ]);
    // }

    /**
     * Display user's bookmarked posts
     */
    // public function bookmarks()
    // {
    //     if (!auth()->check()) {
    //         return redirect()->route('login');
    //     }

    //     $posts = Bookmark::getUserBookmarkedPosts(auth()->id())->paginate(12);

    //     return view('web.blog.bookmarks', compact('posts'));
    // }

    /**
     * Get blog statistics for API
     */
    public function getStats()
    {
        $stats = [
            'total_posts' => Post::published()->count(),
            'total_authors' => \App\Models\User::whereHas('posts', function($q) {
                $q->published();
            })->count(),
            'total_comments' => Comment::approved()->count(),
            'total_categories' => Category::active()->count(),
            'total_tags' => Tag::active()->count(),
            'latest_posts' => Post::published()
                ->with(['author', 'category'])
                ->latest('published_at')
                ->limit(5)
                ->get(),
            'popular_posts' => Post::published()
                ->with(['author', 'category'])
                ->orderByDesc('views_count')
                ->limit(5)
                ->get(),
        ];

        return response()->json($stats);
    }

    /**
     * Send email notification for new comment
     */
    private function sendNewCommentNotification(Comment $comment)
    {
        try {
            // Send email to admin
            Mail::to($this->adminEmail)->send(new NewCommentNotification($comment));
            
            // Log successful email sending
            Log::info('New comment email notification sent', [
                'comment_id' => $comment->id,
                'post_id' => $comment->post_id,
                'user_id' => $comment->user_id,
                'admin_email' => $this->adminEmail
            ]);

        } catch (\Exception $e) {
            // Log email sending failure but don't fail the comment submission
            Log::error('Failed to send new comment email notification', [
                'comment_id' => $comment->id,
                'error' => $e->getMessage(),
                'admin_email' => $this->adminEmail
            ]);
        }
    }

    /**
     * Send test email notification (for testing purposes)
     */
    public function sendTestEmail()
    {
        try {
            // Get a recent comment for testing
            $comment = Comment::with(['user', 'post.author', 'post.category'])->latest()->first();
            
            if (!$comment) {
                return response()->json(['error' => 'No comments found for testing'], 404);
            }

            Mail::to($this->adminEmail)->send(new NewCommentNotification($comment));
            
            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully to ' . $this->adminEmail
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pending comments count for admin dashboard
     */
    public function getPendingCommentsCount()
    {
        $count = Comment::where('is_approved', false)->count();
        
        return response()->json([
            'pending_comments' => $count
        ]);
    }

    /**
     * Get recent comments activity
     */
    public function getRecentCommentsActivity($limit = 10)
    {
        $comments = Comment::with(['user', 'post:id,title,slug'])
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'content' => substr($comment->content, 0, 100) . (strlen($comment->content) > 100 ? '...' : ''),
                    'user_name' => $comment->user->name,
                    'post_title' => $comment->post->title,
                    'post_slug' => $comment->post->slug,
                    'is_approved' => $comment->is_approved,
                    'created_at' => $comment->created_at->diffForHumans(),
                ];
            });

        return response()->json($comments);
    }
}