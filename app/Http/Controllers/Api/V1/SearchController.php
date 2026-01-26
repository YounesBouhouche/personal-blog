<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\SearchRequest;
use App\Http\Resources\Api\V1\PostResource;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Exception;

class SearchController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(SearchRequest $request)
    {
        $tags = $request->input('tags');
        $posts = Post::where('title', 'like', '%' . $request->input('query') . '%')
            ->orWhere('content', 'like', '%' . $request->input('query') . '%')
//            ->whereFullText(['title', 'content'], $request->input('query'))
//            ->whereHas('tags', function ($query) use ($tags) {
//                $query->whereIn('name', $tags);
//            })
            ->where('category_id', $request->input('category_id'))
            ->visibleTo($request->user())
            ->with(['author', 'tags', 'category'])
            ->get();
        return $this->sendResponse(PostResource::collection($posts), 'Posts retrieved successfully');
    }
}
