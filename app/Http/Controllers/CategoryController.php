<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\Api\V1\CategoryCollection;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Http\Resources\Api\V1\PostResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    public function index()
    {
        return $this->sendResponse(
            CategoryResource::collection(Category::all()->sortBy('name')),
        );
    }

    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        return $this->sendResponse(CategoryResource::make($category));
    }

    public function posts(String $slug)
    {
        $category = Category::where('slug', $slug)->withPosts()->firstOrFail();
        return $this->sendResponse(PostResource::collection($category->posts), 'Posts retrieved successfully');
    }
}
