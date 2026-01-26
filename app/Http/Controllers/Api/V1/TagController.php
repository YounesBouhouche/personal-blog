<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\PostResource;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TagController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->sendResponse(Tag::all(), 'Tags retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:tags,name',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }
        $tag = Tag::create([
            'name' => $request->name,
        ]);
        return $this->sendResponse($tag, 'Tag created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $tag = Tag::where('slug', $slug)->first()->with('posts');

        if (!isset($tag))
            return $this->sendError('Tag not found.');

        return $this->sendResponse(PostResource::collection($tag->posts), 'Tag retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $name)
    {
        $tag = Tag::find($name);
        if (!isset($tag)) {
            return $this->sendError('Tag not found.');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:tags,name,' . $tag->id,
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }
        $tag->update([
            'name' => $request->name,
        ]);
        return $this->sendResponse($tag, 'Tag updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $name)
    {
        $tag = Tag::find($name);
        if (!isset($tag)) {
            return $this->sendError('Tag not found.');
        }
        $tag->delete();
        return $this->sendResponse(null, 'Tag deleted successfully');
    }
}
