<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasSlug;

    protected $guarded = ['id'];

    public function categories(){
        return $this->belongsToMany(Category::class);
    }

    public function images(){
        return $this->morphMany(Image::class, 'imageable');
    }

    public function prices(){
        return $this->hasMany(Price::class);
    }

    public function compareLists(){
        return $this->hasMany(CompareList::class);
    }

    public function isAvailable(): bool{
        return $this->status === 'available';
    }

    public function isUnavailable(): bool{
        return $this->status === 'unavailable';
    }

}
