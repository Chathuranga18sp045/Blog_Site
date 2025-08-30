<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Like extends Model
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
     * Get the user who liked the post
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the post that was liked
     */
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Scope for a specific user's likes
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for a specific post's likes
     */
    public function scopeByPost($query, $postId)
    {
        return $query->where('post_id', $postId);
    }

    /**
     * Toggle like for a post by a user
     */
    public static function toggleLike($postId, $userId)
    {
        $like = static::where('post_id', $postId)->where('user_id', $userId)->first();
        
        if ($like) {
            $like->delete();
            return false; // Unlike
        } else {
            static::create([
                'post_id' => $postId,
                'user_id' => $userId,
            ]);
            return true; // Like
        }
    }
}