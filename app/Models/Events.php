<?php

namespace App\Models;

use App\Models\EventCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Events extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function images()
    {
        return $this->hasMany(EventImage::class, 'event_id');
    }

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'category_id', 'id');
    }
}
