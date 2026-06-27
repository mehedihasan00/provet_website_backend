<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventImage extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function event() {
        return $this->belongsTo(Events::class);
    }

}
