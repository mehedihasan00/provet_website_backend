<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomePageAbout extends Model
{
    use SoftDeletes;

    protected $casts = [
        'status' => 'boolean',
    ];
    
    protected $guarded = [];
}
