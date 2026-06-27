<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $casts = [
        'status' => 'boolean',
    ];

    protected $guarded = [];

    public function category() {
        return $this->belongsTo(ProductCategory::class, 'category_id', 'id');
    }
    public function productCompany() {
        return $this->belongsTo(ProductsCompany::class, 'product_company_id', 'id');
    }
}
