<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @OA\Schema(
 *     title="Post",
 *     description="Post model",
 *     @OA\Property(property="id", type="integer", readOnly=true),
 *     @OA\Property(property="title", type="string"),
 *     @OA\Property(property="content", type="string"),
 *     @OA\Property(property="slug", type="string"),
 *     @OA\Property(property="excerpt", type="string", nullable=true),
 *     @OA\Property(property="user_id", type="integer"),
 *     @OA\Property(property="created_at", type="string", format="date-time", readOnly=true),
 *     @OA\Property(property="updated_at", type="string", format="date-time", readOnly=true),
 * )
 */
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $guarded = [];

    function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    function comments_count(): int
    {
        return $this->comments()->count();
    }

    function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    function isOwnedBy(string $user_id): bool
    {
        return $this->user_id == $user_id;
    }

    function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'likes');
    }

    function isLikedBy(?int $user_id): bool
    {
        return $this->likes()->where('user_id', $user_id)->exists();
    }

    function saves(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saves');
    }

    function isSavedBy(?int $user_id): bool
    {
        return $this->likes()->where('user_id', $user_id)->exists();
    }

    function scopeVisibleTo(Builder $query, ?User $user): Builder {
        // admin should see all posts
        // author should see only their own posts and published posts
        // others should see only published posts

        if ($user?->isAdmin()) {
            return $query;
        }

        if ($user) {
            return $query->where(function (Builder $query) use ($user) {
                $query->where('status', 'published')
                    ->where('published_at', '<=', now())
                    ->orWhere('user_id', $user->id);
            });
        }

        return $query->where('status', 'published')->where('published_at', '<=', now());
    }

    protected static function booted()
    {
        static::saving(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = str($post->title)->slug();
            }
            $post->reading_time = (int) ceil(str_word_count(strip_tags($post->content)) / 200);
        });
    }
}
