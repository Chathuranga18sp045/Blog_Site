<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Mail\CommentApproved;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class CommentController extends Controller
{
    /**
     * Display a listing of comments
     */
    public function index(Request $request)
    {
        $query = Comment::with(['user', 'post.author']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('post', function ($postQuery) use ($search) {
                      $postQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'approved':
                    $query->where('is_approved', true);
                    break;
                case 'pending':
                    $query->where('is_approved', false);
                    break;
            }
        }

        // Filter by post
        if ($request->filled('post')) {
            $query->where('post_id', $request->post);
        }

        // Filter by user
        if ($request->filled('user')) {
            $query->where('user_id', $request->user);
        }

        // Filter by type (comment or reply)
        if ($request->filled('type')) {
            switch ($request->type) {
                case 'comments':
                    $query->whereNull('parent_id');
                    break;
                case 'replies':
                    $query->whereNotNull('parent_id');
                    break;
            }
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $comments = $query->paginate(20)->appends($request->all());

        // Get filter options
        $posts = Post::select('id', 'title')->orderBy('title')->get();
        $users = User::select('id', 'name')->orderBy('name')->get();

        $stats = [
            'total' => Comment::count(),
            'approved' => Comment::where('is_approved', true)->count(),
            'pending' => Comment::where('is_approved', false)->count(),
            'comments' => Comment::whereNull('parent_id')->count(),
            'replies' => Comment::whereNotNull('parent_id')->count(),
            'today' => Comment::whereDate('created_at', today())->count(),
        ];

        return view('admin.comments.index', compact('comments', 'posts', 'users', 'stats'));
    }

    /**
     * Display the specified comment
     */
    public function show(Comment $comment)
    {
        $comment->load(['user', 'post.author', 'parent.user', 'replies.user']);
        
        return view('admin.comments.show', compact('comment'));
    }

    /**
     * Show the form for editing the specified comment
     */
    public function edit(Comment $comment)
    {
        return view('admin.comments.edit', compact('comment'));
    }

    /**
     * Update the specified comment
     */
    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'is_approved' => 'boolean',
        ]);

        $wasApproved = $comment->is_approved;
        $comment->update($validated);

        // Send notification if comment was just approved
        if (!$wasApproved && $validated['is_approved']) {
            $this->sendApprovalNotification($comment);
        }

        return redirect()
            ->route('admin.comments.show', $comment)
            ->with('success', 'Comment updated successfully!');
    }

    /**
     * Remove the specified comment
     */
    public function destroy(Comment $comment)
    {
        // Delete all replies first
        $comment->replies()->delete();
        
        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comment deleted successfully!');
    }

    /**
     * Approve a comment
     */
    // public function approve(Comment $comment)
    // {
    //     $comment->update(['is_approved' => true]);
        
    //     // Send notification
    //     $this->sendApprovalNotification($comment);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Comment approved successfully!'
    //     ]);
    // }

    /**
     * Reject (unapprove) a comment
     */
    // public function reject(Comment $comment)
    // {
    //     $comment->update(['is_approved' => false]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Comment rejected successfully!'
    //     ]);
    // }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'comments' => 'required|array',
            'comments.*' => 'exists:comments,id',
        ]);

        $comments = Comment::whereIn('id', $validated['comments'])->get();
        $processed = 0;

        foreach ($comments as $comment) {
            switch ($validated['action']) {
                case 'approve':
                    if (!$comment->is_approved) {
                        $comment->update(['is_approved' => true]);
                        $this->sendApprovalNotification($comment);
                        $processed++;
                    }
                    break;
                
                case 'reject':
                    if ($comment->is_approved) {
                        $comment->update(['is_approved' => false]);
                        $processed++;
                    }
                    break;
                
                case 'delete':
                    // Delete replies first
                    $comment->replies()->delete();
                    $comment->delete();
                    $processed++;
                    break;
            }
        }

        $message = ucfirst($validated['action']) . " action completed for {$processed} comments.";

        return redirect()
            ->route('admin.comments.index')
            ->with('success', $message);
    }

    /**
     * Get recent comments for dashboard
     */
    public function getRecentComments($limit = 5)
    {
        return Comment::with(['user', 'post'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get comment statistics
     */
    public function getStats()
    {
        return [
            'total' => Comment::count(),
            'approved' => Comment::where('is_approved', true)->count(),
            'pending' => Comment::where('is_approved', false)->count(),
            'today' => Comment::whereDate('created_at', today())->count(),
            'this_week' => Comment::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => Comment::whereMonth('created_at', now()->month)->count(),
        ];
    }

    /**
     * Search users for filter (API)
     */
    public function searchUsers(Request $request)
    {
        $query = $request->get('q');
        
        $users = User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'name', 'email']);

        return response()->json($users);
    }

    /**
     * Get comments by post (API)
     */
    public function getCommentsByPost(Request $request, Post $post)
    {
        $comments = Comment::where('post_id', $post->id)
            ->with(['user', 'replies.user'])
            ->whereNull('parent_id') // Only parent comments
            ->approved()
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($comments);
    }

    /**
     * Send approval notification email
     */
    private function sendApprovalNotification(Comment $comment)
    {
        try {
            if ($comment->user && $comment->user->email) {
                Mail::to($comment->user->email)->send(new CommentApproved($comment));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send comment approval notification: ' . $e->getMessage());
        }
    }

    /**
     * Export comments to CSV
     */
    public function exportCsv(Request $request)
    {
        $query = Comment::with(['user', 'post']);

        // Apply same filters as index
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'approved':
                    $query->where('is_approved', true);
                    break;
                case 'pending':
                    $query->where('is_approved', false);
                    break;
            }
        }

        $comments = $query->orderBy('created_at', 'desc')->get();

        $filename = 'comments_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($comments) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID',
                'Post Title',
                'Author Name',
                'Author Email',
                'Content',
                'Status',
                'Type',
                'Created At',
                'Updated At'
            ]);

            foreach ($comments as $comment) {
                fputcsv($file, [
                    $comment->id,
                    $comment->post->title ?? 'N/A',
                    $comment->user->name ?? 'Anonymous',
                    $comment->user->email ?? 'N/A',
                    strip_tags($comment->content),
                    $comment->is_approved ? 'Approved' : 'Pending',
                    $comment->parent_id ? 'Reply' : 'Comment',
                    $comment->created_at->format('Y-m-d H:i:s'),
                    $comment->updated_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
 * Approve comment from email link (GET request)
 */
public function approveFromEmail(Comment $comment)
{
    try {
        $comment->update(['is_approved' => true]);
        
        // Log the approval
        Log::info('Comment approved via email link', [
            'comment_id' => $comment->id,
            'post_id' => $comment->post_id,
            'approved_by' => auth()->id(),
        ]);

        // Load relationships for display
        $comment->load(['user', 'post']);
        
        return view('admin.comments.email-approved', compact('comment'))
            ->with('success', 'Comment has been successfully approved!');
            
    } catch (\Exception $e) {
        Log::error('Failed to approve comment via email', [
            'comment_id' => $comment->id,
            'error' => $e->getMessage(),
        ]);
        
        return redirect()->route('admin.comments.index')
            ->with('error', 'Failed to approve comment. Please try again.');
    }
}

/**
 * Reject comment from email link (GET request)
 */
public function rejectFromEmail(Comment $comment)
{
    try {
        // Instead of deleting, you might want to mark as rejected
        $comment->update([
            'is_approved' => false,
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
        ]);
        
        // Or if you want to delete the comment:
        // $comment->delete();
        
        // Log the rejection
        Log::info('Comment rejected via email link', [
            'comment_id' => $comment->id,
            'post_id' => $comment->post_id,
            'rejected_by' => auth()->id(),
        ]);

        // Load relationships for display
        $comment->load(['user', 'post']);
        
        return view('admin.comments.email-rejected', compact('comment'))
            ->with('success', 'Comment has been rejected.');
            
    } catch (\Exception $e) {
        Log::error('Failed to reject comment via email', [
            'comment_id' => $comment->id,
            'error' => $e->getMessage(),
        ]);
        
        return redirect()->route('admin.comments.index')
            ->with('error', 'Failed to reject comment. Please try again.');
    }
}

/**
 * Original approve method for AJAX/form requests (POST)
 */
public function approve(Comment $comment)
{
    try {
        $comment->update(['is_approved' => true]);
        
        return response()->json([
            'success' => true,
            'message' => 'Comment approved successfully!'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to approve comment.'
        ], 500);
    }
}

/**
 * Original reject method for AJAX/form requests (POST)
 */
public function reject(Comment $comment)
{
    try {
        $comment->update([
            'is_approved' => false,
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Comment rejected successfully!'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to reject comment.'
        ], 500);
    }
}
}