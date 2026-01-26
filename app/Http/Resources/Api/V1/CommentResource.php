<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => UserResource::make($this->user),
            'post_id' => $this->post_id,
            'body' => $this->body,
            'replies' => CommentResource::collection($this->replies),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
