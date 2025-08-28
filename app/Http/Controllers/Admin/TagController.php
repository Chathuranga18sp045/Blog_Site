<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    /**
     * Display a listing of tags
     */
    public function index(Request $request)
    {
        $query = Tag::withCount(['posts', 'activePosts']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->status === 'active' ? 1 : 0;
            $query->where('is_active', $status);
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $tags = $query->paginate(20)->appends($request->all());

        $stats = [
            'total' => Tag::count(),
            'active' => Tag::where('is_active', true)->count(),
            'inactive' => Tag::where('is_active', false)->count(),
            'with_posts' => Tag::has('posts')->count(),
        ];

        return view('admin.tags.index', compact('tags', 'stats'));
    }

    /**
     * Show the form for creating a new tag
     */
    public function create()
    {
        return view('admin.tags.create');
    }

    /**
     * Store a newly created tag
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tags,slug',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Ensure slug is unique
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Tag::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Set default active status
        $validated['is_active'] = $request->boolean('is_active', true);

        $tag = Tag::create($validated);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Tag created successfully!');
    }

    /**
     * Display the specified tag
     */
    public function show(Tag $tag)
    {
        $tag->load(['posts' => function ($query) {
            $query->withCount(['comments', 'likes', 'bookmarks'])
                  ->with('author')
                  ->latest();
        }]);

        return view('admin.tags.show', compact('tag'));
    }

    /**
     * Show the form for editing the specified tag
     */
    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Update the specified tag
     */
    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('tags', 'slug')->ignore($tag->id)
            ],
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Set active status
        $validated['is_active'] = $request->boolean('is_active', false);

        $tag->update($validated);

        return redirect()
            ->route('admin.tags.edit', $tag)
            ->with('success', 'Tag updated successfully!');
    }

    /**
     * Remove the specified tag
     */
    public function destroy(Tag $tag)
    {
        // Check if tag has posts
        if ($tag->posts()->count() > 0) {
            return redirect()
                ->route('admin.tags.index')
                ->with('error', 'Cannot delete tag that has posts. Please remove the tag from posts first.');
        }

        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Tag deleted successfully!');
    }

    /**
     * Toggle tag status
     */
    public function toggleStatus(Tag $tag)
    {
        $tag->update([
            'is_active' => !$tag->is_active
        ]);

        $status = $tag->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success' => true,
            'is_active' => $tag->is_active,
            'message' => "Tag {$status} successfully!"
        ]);
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'tags' => 'required|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $tags = Tag::whereIn('id', $validated['tags'])->get();
        $processed = 0;
        $errors = [];

        foreach ($tags as $tag) {
            switch ($validated['action']) {
                case 'delete':
                    if ($tag->posts()->count() > 0) {
                        $errors[] = "Tag '{$tag->name}' has posts and cannot be deleted.";
                        continue 2;
                    }
                    $tag->delete();
                    $processed++;
                    break;
                
                case 'activate':
                    $tag->update(['is_active' => true]);
                    $processed++;
                    break;
                
                case 'deactivate':
                    $tag->update(['is_active' => false]);
                    $processed++;
                    break;
            }
        }

        $message = ucfirst($validated['action']) . " action completed for {$processed} tags.";
        
        if (!empty($errors)) {
            $message .= ' Some tags could not be processed: ' . implode(' ', $errors);
        }

        return redirect()
            ->route('admin.tags.index')
            ->with('success', $message);
    }

    /**
     * Search tags (API)
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $tags = Tag::where('name', 'like', "%{$query}%")
            ->active()
            ->limit(10)
            ->get(['id', 'name', 'slug', 'color', 'is_active']);

        return response()->json($tags);
    }

    /**
     * Get popular colors for suggestions
     */
    public function getPopularColors()
    {
        $colors = [
            '#3B82F6', // Blue
            '#EF4444', // Red
            '#10B981', // Green
            '#F59E0B', // Yellow
            '#8B5CF6', // Purple
            '#EC4899', // Pink
            '#06B6D4', // Cyan
            '#84CC16', // Lime
            '#F97316', // Orange
            '#6366F1', // Indigo
            '#14B8A6', // Teal
            '#F43F5E', // Rose
        ];

        return response()->json($colors);
    }
}