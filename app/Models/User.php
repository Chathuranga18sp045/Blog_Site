<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasRoles;
    
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'provider',
        'provider_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

     public function getProfilePhotoUrlAttribute(): string
    {
        // If user has an OAuth avatar, return it
        if ($this->avatar) {
            return $this->avatar;
        }

        // Otherwise, use Jetstream's default profile photo logic
        return $this->profilePhotoUrl ?? $this->defaultProfilePhotoUrl();
    }

    /**
     * Check if user registered via OAuth
     *
     * @return bool
     */
    public function isOAuthUser(): bool
    {
        return !is_null($this->provider);
    }

    /**
     * Check if user registered via regular email/password
     *
     * @return bool
     */
    public function isRegularUser(): bool
    {
        return is_null($this->provider);
    }

    /**
     * Get the user's display avatar URL
     *
     * @return string
     */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar ?? $this->profile_photo_url;
    }

    /**
     * Blog Relationships
     */

    /**
     * Get all posts authored by this user
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Get all published posts by this user
     */
    public function publishedPosts()
    {
        return $this->hasMany(Post::class)->published();
    }

    /**
     * Get all draft posts by this user
     */
    public function draftPosts()
    {
        return $this->hasMany(Post::class)->draft();
    }

    /**
     * Get all comments made by this user
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get all approved comments made by this user
     */
    public function approvedComments()
    {
        return $this->hasMany(Comment::class)->approved();
    }

    /**
     * Get all likes made by this user
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Get all bookmarks made by this user
     */
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * Get all posts liked by this user
     */
    public function likedPosts()
    {
        return $this->belongsToMany(Post::class, 'likes')->withTimestamps();
    }

    /**
     * Get all posts bookmarked by this user
     */
    public function bookmarkedPosts()
    {
        return $this->belongsToMany(Post::class, 'bookmarks')->withTimestamps();
    }

    /**
     * Role-based helper methods
     */

    /**
     * Check if user can create posts
     */
    public function canCreatePosts()
    {
        return $this->hasAnyRole(['admin', 'editor']);
    }

    /**
     * Check if user can moderate comments
     */
    public function canModerateComments()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user can manage categories and tags
     */
    public function canManageCategories()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user can manage users
     */
    public function canManageUsers()
    {
        return $this->hasRole('admin');
    }

    /**
     * Get user stats
     */
    public function getStatsAttribute()
    {
        return [
            'total_posts' => $this->posts()->count(),
            'published_posts' => $this->publishedPosts()->count(),
            'draft_posts' => $this->draftPosts()->count(),
            'total_comments' => $this->comments()->count(),
            'total_likes' => $this->likes()->count(),
            'total_bookmarks' => $this->bookmarks()->count(),
            'posts_views' => $this->posts()->sum('views_count'),
            'posts_likes' => Like::whereIn('post_id', $this->posts()->pluck('id'))->count(),
        ];
    }
}
