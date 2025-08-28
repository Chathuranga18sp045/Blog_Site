<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'editor', 'reader']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Post $post): bool
    {
        // Admin can view all posts
        if ($user->hasRole('admin')) {
            return true;
        }

        // Editors can view all posts
        if ($user->hasRole('editor')) {
            return true;
        }

        // Authors can view their own posts
        if ($post->user_id === $user->id) {
            return true;
        }

        // Published posts can be viewed by anyone
        if ($post->status === 'published') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'editor']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Post $post): bool
    {
        // Admin can update all posts
        if ($user->hasRole('admin')) {
            return true;
        }

        // Editors can update all posts
        if ($user->hasRole('editor')) {
            return true;
        }

        // Authors can update their own posts
        return $post->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Post $post): bool
    {
        // Admin can delete all posts
        if ($user->hasRole('admin')) {
            return true;
        }

        // Editors can delete all posts
        if ($user->hasRole('editor')) {
            return true;
        }

        // Authors can delete their own posts
        return $post->user_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Post $post): bool
    {
        return $this->delete($user, $post);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        // Only admin can force delete
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can publish the model.
     */
    public function publish(User $user, Post $post): bool
    {
        // Admin can publish all posts
        if ($user->hasRole('admin')) {
            return true;
        }

        // Editors can publish all posts
        if ($user->hasRole('editor')) {
            return true;
        }

        // Authors can publish their own posts
        return $post->user_id === $user->id;
    }

    /**
     * Determine whether the user can moderate comments on the post.
     */
    public function moderateComments(User $user, Post $post): bool
    {
        // Admin can moderate all comments
        if ($user->hasRole('admin')) {
            return true;
        }

        // Post authors can moderate comments on their own posts
        return $post->user_id === $user->id;
    }
}