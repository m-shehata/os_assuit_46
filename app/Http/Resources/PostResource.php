<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class PostResource extends JsonResource {

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        return [
            'id'           => $this->id,
            'title'        => ucfirst($this->title),
            'description'  => Str::limit($this->description, 200),
            'user'         => UserResource::make($this->user),
            'publish_date' => $this->created_at
        ];
    }
}
