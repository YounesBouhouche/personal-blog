<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\PaginationRequest;
use App\Http\Requests\Api\V1\StorePostRequest;
use App\Http\Resources\Api\V1\PostResource;
use App\Http\Resources\Api\V1\CommentCollection;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/v1/posts",
     *     summary="Get a list of posts",
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Post"))
     *     )
     * )
     * @param PaginationRequest $request
     * @return JsonResponse
     */
    public function index(PaginationRequest $request)
    {
        return $this->sendPaginatedResponse(
            Post::visibleTo($request->user())
                ->latest()
                ->with(['author', 'tags', 'category'])
                ->paginate($request->getPerPage()),
            'Posts retrieved successfully',
            collectionTransformer: fn ($collection) => PostResource::collection($collection)
        );
    }

    /**
     * @OA\Post(
     *     path="/api/v1/posts",
     *     summary="Create a new post",
     *     tags={"Posts"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="My First Post"),
     *             @OA\Property(property="content", type="string", example="This is the content of my first post."),
     *             @OA\Property(property="tags", type="array", @OA\Items(type="string"), example={"Laravel", "API"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Post created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Post")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     * )
     */
    public function store(StorePostRequest $request)
    {
        if ($request->validator()->fails())
            return $this->sendError('Validation Error', $request->validator()->errors(), 400);

        $attributes = $request->except('tags');

        $post = auth()->user()->posts()->create($attributes);

        if ($request->has('tags')) {
            $tags = [];
            foreach ($request->input('tags') as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tags[] = $tag->id;
            }
            $post->tags()->sync($tags);
        }

        return $this->sendResponse(new PostResource($post), 'Post created successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/posts/{id}",
     *     summary="Get post details",
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Post ID",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/Post")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Post not found"
     *     )
     * )
     */
    public function show(String $slug)
    {
        $post = Post::where('slug', $slug)->with(['author', 'tags', 'category'])->firstOrFail();

//        $this->authorize('view', $post);

        return $this->sendResponse(new PostResource($post), 'Post retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make(
            $request->all(), [
                'title' => 'sometimes|required|string|max:255',
                'content' => 'sometimes|required|string',
                'tags' => 'sometimes|array',
                'tags.*' => 'string|max:50',
                'status' => 'required|in:draft,published',
            ]
        );
        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), 400);
        }
        $post = Post::find($id);
        if (!isset($post)) {
            return $this->sendError('Post not found');
        }
        $post->update($validator->validated()->except('tags'));
        if ($request->has('tags')) {
            $tags = [];
            foreach ($request->input('tags') as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tags[] = $tag->id;
            }
            $post->tags()->sync($tags);
        }
        return $this->sendResponse(new PostResource($post), 'Post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!Post::exists($id)) {
            return $this->sendError('Post not found');
        }
        Post::destroy($id);
        return $this->sendResponse(null, 'Post deleted successfully');
    }

    /**
     * @param string $postId
     * @return JsonResponse
     * @OA\Get(
     *     path="/api/v1/posts/{id}/comments",
     *     summary="Get comments for a post",
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Post ID",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Comment"))
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Post not found"
     *     )
     * )
     */
    public function comments(string $postId)
    {
        if (!Post::exists($postId)) {
            return $this->sendError('Post not found');
        }
        $comments = Comment::ofPost($postId)->with('user')->get();
        return $this->sendResponse(new CommentCollection($comments), 'Comments retrieved successfully');
    }

    public function like(string $id)
    {
        $post = Post::findOrFail($id);
        $isLiked = $post->likes()->where('user_id', auth()->id())->exists();
        if ($isLiked) {
            $post->likes()->detach(auth()->id());
        } else {
            $post->likes()->attach(auth()->id());
        }
        return $this->sendResponse([
            'is_liked' => !$isLiked,
            'likes_count' => $post->likes()->count(),
        ], 'Post liked successfully');
    }

    public function save(string $id)
    {
        $post = Post::findOrFail($id);
        $isLiked = $post->saves()->where('user_id', auth()->id())->exists();
        if ($isLiked) {
            $post->saves()->where('user_id', auth()->id())->delete();
            return $this->sendResponse([
                'is_saved' => false,
            ], 'Post unsaved successfully');
        }
        $post->saves()->create(['user_id' => auth()->id()]);
        return $this->sendResponse([
            'is_saved' => true,
        ], 'Post saved successfully');
    }
}
