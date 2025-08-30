NEW COMMENT NOTIFICATION
=========================

A new comment is awaiting your approval on your blog.

POST DETAILS:
Title: {{ $post->title }}
Category: {{ $post->category->name }}
Author: {{ $post->author->name }}
Published: {{ $post->published_at->format('F j, Y \a\t g:i A') }}

COMMENT DETAILS:
Commenter: {{ $commenter->name }}
Email: {{ $commenter->email }}
Submitted: {{ $comment->created_at->format('F j, Y \a\t g:i A') }}
@if($comment->parent_id)
Reply to: Comment #{{ $comment->parent_id }}
@endif

COMMENT CONTENT:
"{{ $comment->content }}"

STATISTICS:
- Approved Comments: {{ $post->comments()->approved()->count() }}
- Pending Comments: {{ $post->comments()->where('is_approved', false)->count() }}
- Total Views: {{ number_format($post->views_count) }}

QUICK ACTIONS:
- Approve Comment: {{ $approveUrl }}
- Manage All Comments: {{ $adminUrl }}
- View Post: {{ $postUrl }}

ADMIN PANEL: {{ url('/admin') }}

---
Blogistry - Powered By Vampior Designs
This is an automated notification. Please do not reply to this email.