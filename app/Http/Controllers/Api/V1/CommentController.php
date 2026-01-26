<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\StoreCommentRequest;
use App\Http\Resources\Api\V1\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Validator;

class CommentController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $slug)
    {
        $post = Post::where('slug', $slug)->with(['comments'])->firstOrFail();
        $comments = $post->comments()->where('parent_id', null)->with(['user', 'replies'])->get();
        return $this->sendResponse(CommentResource::collection($comments), 'Comments retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $slug, StoreCommentRequest $request)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $comment = $post->comments()->create($request->merge(['user_id' => auth()->id()])->array());
        return $this->sendResponse(new CommentResource($comment), 'Comment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * @OA\Patch(
     *     path="/api/v1/comments/{comment}",
     *     summary="Update an existing comment",
     *     tags={"Comments"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="comment",
     *         in="path",
     *         description="ID of the comment to update",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="body", type="string", maxLength=1000, example="Updated comment body")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment updated successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Comment")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Comment not found"
     *     )
     * )
     */
    public function update(string $id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'body' => 'required|string|max:1000',
        ]);
        $validator->validate();
        $comment = Comment::findOrFail($id);
        $this->authorize('update', $comment);
        $comment->body = $validator->getValue('body');
        $comment->save();
        return $this->sendResponse(new CommentResource($comment), 'Comment updated successfully.');
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/comments/{comment}",
     *     summary="Delete a comment",
     *     tags={"Comments"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="comment",
     *         in="path",
     *     description="ID of the comment to delete",
     *     required=true,
     *     @OA\Schema(type="string")
     *    ),
     *     @OA\Response(
     *     response=200,
     *     description="Comment deleted successfully",
     *     ),
     *     @OA\Response(
     *     response=403,
     *     description="Unauthorized"
     *     ),
     *     @OA\Response(
     *     response=404,
     *     description="Comment not found"
     *     )
     * )
     */
    public function destroy(string $id)
    {
        $comment = Comment::query()->findOrFail($id);
        $this->authorize('delete', $comment);
        Comment::destroy($id);
        return $this->sendResponse([], 'Comment deleted successfully.');
    }
}
