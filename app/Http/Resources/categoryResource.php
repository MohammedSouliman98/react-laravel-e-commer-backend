<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class categoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            "id" => $this->id,
            "name" => $this->name,
            "images" => $this->getMedia('*')->map(function ($image) {
                return  [
                    'name' =>     $image->file_name,
                    "url" =>   $image->getUrl(),
                    "size" =>   $image->size,
                ];
            }),
        ];
    }
}
