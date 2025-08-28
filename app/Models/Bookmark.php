<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bookmark extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'post_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who bookmarked the post
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the post that was bookmarked
     */
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Scope for a specific user's bookmarks
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for a specific post's bookmarks
     */
    public function scopeByPost($query, $postId)
    {
        return $query->where('post_id', $postId);
    }

    /**
     * Toggle bookmark for a post by a user
     */
    public static function toggleBookmark($postId, $userId)
    {
        $bookmark = static::where('post_id', $postId)->where('user_id', $userId)->first();
        
        if ($bookmark) {
            $bookmark->delete();
            return false; // Remove bookmark
        } else {
            static::create([
                'post_id' => $postId,
                'user_id' => $userId,
            ]);
            return true; // Add bookmark
        }
    }

    /**
     * Get user's bookmarked posts
     */
    public static function getUserBookmarkedPosts($userId)
    {
        return Post::whereIn('id', static::where('user_id', $userId)->pluck('post_id'))
                   ->published()
                   ->with(['author', 'category', 'tags'])
                   ->latest('created_at');
    }
}