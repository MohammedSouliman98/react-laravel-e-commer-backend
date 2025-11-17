<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class productResource extends JsonResource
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
            "price" => $this->price,
            "discount" => $this->discount,
            "category_id" => $this->categorys->id,
            "category_name" => $this->categorys->name,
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
