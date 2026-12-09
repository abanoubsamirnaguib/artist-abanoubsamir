<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PhotoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'src' => $this->image_path,
            'position' => $this->position,
            'publishedAt' => $this->created_at,
            'media_type' => 'IMAGE',
        ];
    }
}
