<?php

namespace App\Models;

use App\Models\product;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class category extends Model implements HasMedia
{

    use InteractsWithMedia;

    protected $fillable = ['name'];


    public function products()
    {
        return $this->hasMany(product::class);
    }
}
