<?php

namespace App\Models;

use App\Models\category;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class product extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'category',
        'price',
        'discount',
        'number',
    ];

    public function categorys()
    {
        return $this->belongsTo(category::class, 'category');
    }
}
