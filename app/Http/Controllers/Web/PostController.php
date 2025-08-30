<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    /**
     * Display a listing of user's posts
     */
    public function myPosts(Request $request)
    {
        $query = Post::where('user_id', auth()->id())
            ->with(['category', 'tags'])
            ->withCount(['comments', 'likes', 'bookmarks']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $posts = $query->paginate(12)->appends($request->all());

        // Get categories for filter dropdown
        $categories = Category::active()->get();

        // Statistics for user's posts
        $stats = [
            'total' => Post::where('user_id', auth()->id())->count(),
            'published' => Post::where('user_id', auth()->id())->where('status', 'published')->count(),
            'draft' => Post::where('user_id', auth()->id())->where('status', 'draft')->count(),
            'archived' => Post::where('user_id', auth()->id())->where('status', 'archived')->count(),
        ];

        return view('web.posts.my-posts', compact('posts', 'categories', 'stats'));
    }

    /**
     * Show the form for creating a new post
     */
    public function create()
    {
        // Check if user has permission to create posts
        if (!auth()->user()->hasRole(['admin', 'editor'])) {
            abort(403, 'You do not have permission to create posts.');
        }

        $categories = Category::active()->get();
        $tags = Tag::active()->get();
        
        return view('web.posts.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created post
     */
    public function store(Request $request)
    {
        // Check if user has permission to create posts
        if (!auth()->user()->hasRole(['admin', 'editor'])) {
            abort(403, 'You do not have permission to create posts.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048', // 2MB max
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:160',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Ensure slug is unique
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Post::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Handle image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        // Set published_at if status is published and date is not set
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Set author
        $validated['user_id'] = auth()->id();

        // Create post
        $post = Post::create($validated);

        // Attach tags
        if (!empty($validated['tags'])) {
            $post->tags()->attach($validated['tags']);
        }

        $message = $validated['status'] === 'published' 
            ? 'Post published successfully!' 
            : 'Post saved as draft!';

        return redirect()
            ->route('posts.my-posts')
            ->with('success', $message);
    }

    /**
     * Display the specified post
     */
    public function show(Post $post)
    {
        // Only allow viewing published posts or user's own posts
        if ($post->status !== 'published' && $post->user_id !== auth()->id()) {
            abort(404);
        }

        $post->load(['author', 'category', 'tags', 'comments.user']);
        
        // Increment view count if not the author
        if (!auth()->check() || auth()->id() !== $post->user_id) {
            $post->increment('views_count');
        }

        // Check if current user has bookmarked this post
        $isBookmarked = auth()->check() 
            ? Bookmark::where('user_id', auth()->id())->where('post_id', $post->id)->exists()
            : false;

        // Get related posts
        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->withCount(['likes', 'comments'])
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('web.posts.show', compact('post', 'isBookmarked', 'relatedPosts'));
    }

    /**
     * Show the form for editing the specified post
     */
    public function edit(Post $post)
    {
        // Check if user can edit this post
        if ($post->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'You do not have permission to edit this post.');
        }

        $categories = Category::active()->get();
        $tags = Tag::active()->get();
        $selectedTags = $post->tags->pluck('id')->toArray();
        
        return view('web.posts.edit', compact('post', 'categories', 'tags', 'selectedTags'));
    }

    /**
     * Update the specified post
     */
    public function update(Request $request, Post $post)
    {
        // Check if user can edit this post
        if ($post->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'You do not have permission to edit this post.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('posts', 'slug')->ignore($post->id)
            ],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:160',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'remove_image' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Handle image removal
        if ($request->boolean('remove_image') && $post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
            $validated['featured_image'] = null;
        }

        // Handle new image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        // Set published_at if status is published and date is not set
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Update post
        $post->update($validated);

        // Sync tags
        if (isset($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        } else {
            $post->tags()->detach();
        }

        $message = $validated['status'] === 'published' 
            ? 'Post updated and published successfully!' 
            : 'Post updated and saved as draft!';

        return redirect()
            ->route('posts.my-posts')
            ->with('success', $message);
    }

    /**
     * Remove the specified post
     */
    public function destroy(Post $post)
    {
        // Check if user can delete this post
        if ($post->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'You do not have permission to delete this post.');
        }

        // Delete featured image if exists
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        // Delete post (cascade will handle related data)
        $post->delete();

        return redirect()
            ->route('posts.my-posts')
            ->with('success', 'Post deleted successfully!');
    }

    /**
     * Handle image uploads for TinyMCE editor
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048' // 2MB max
        ]);

        try {
            $path = $request->file('image')->store('posts/editor-images', 'public');
            $url = Storage::url($path);
            
            return response()->json([
                'url' => $url,
                'success' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Image upload failed: ' . $e->getMessage(),
                'success' => false
            ], 500);
        }
    }

    /**
     * Toggle bookmark status for a post
     */
    public function toggleBookmark(Request $request, Post $post)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $bookmark = Bookmark::where('user_id', auth()->id())
            ->where('post_id', $post->id)
            ->first();

        if ($bookmark) {
            $bookmark->delete();
            $bookmarked = false;
            $message = 'Post removed from bookmarks';
        } else {
            Bookmark::create([
                'user_id' => auth()->id(),
                'post_id' => $post->id
            ]);
            $bookmarked = true;
            $message = 'Post added to bookmarks';
        }

        return response()->json([
            'success' => true,
            'bookmarked' => $bookmarked,
            'message' => $message,
            'bookmarks_count' => $post->bookmarks()->count()
        ]);
    }

    /**
     * Display user's saved/bookmarked posts
     */
    public function savedPosts(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $query = Post::whereHas('bookmarks', function($q) {
                $q->where('user_id', auth()->id());
            })
            ->with(['author', 'category', 'tags'])
            ->withCount(['comments', 'likes', 'bookmarks'])
            ->where('status', 'published');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Sort by bookmark date (most recent bookmarks first)
        $query->join('bookmarks', 'posts.id', '=', 'bookmarks.post_id')
            ->where('bookmarks.user_id', auth()->id())
            ->orderBy('bookmarks.created_at', 'desc')
            ->select('posts.*');

        $posts = $query->paginate(12)->appends($request->all());

        // Get categories for filter dropdown
        $categories = Category::active()->get();

        return view('web.user.saved-posts', compact('posts', 'categories'));
    }

    /**
     * Remove bookmark
     */
    public function removeBookmark(Post $post)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        Bookmark::where('user_id', auth()->id())
            ->where('post_id', $post->id)
            ->delete();

        return redirect()
            ->route('user.saved-posts')
            ->with('success', 'Post removed from bookmarks!');
    }
}