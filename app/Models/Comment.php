<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @OA\Schema(
 *     title="Comment",
 *     description="Comment model",
 *     @OA\Property(property="id", type="integer", readOnly=true),
 *     @OA\Property(property="user_id", type="integer"),
 *     @OA\Property(property="post_id", type="integer"),
 *     @OA\Property(property="parent_id", type="integer", nullable=true),
 *     @OA\Property(property="content", type="string"),
 *     @OA\Property(property="replies", type="array", @OA\Items(ref="#/components/schemas/Comment"), readOnly=true),
 *     @OA\Property(property="created_at", type="string", format="date-time", readOnly=true),
 *     @OA\Property(property="updated_at", type="string", format="date-time", readOnly=true),
 * )
 */
class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

    protected $guarded = [];

    function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    function ofPost(int $post_id)
    {
        return $this->where('post_id', $post_id);
    }

    function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    function isOwnedBy(?int $user_id): bool
    {
        return $this->user->id === $user_id;
    }
}
