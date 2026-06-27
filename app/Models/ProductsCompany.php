<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductsCompany extends Model
{
    use SoftDeletes;

    protected $casts = [
        'status' => 'boolean',
    ];

    protected $guarded = [];

    public function categories()
    {
        return $this->belongsToMany(
            ProductCategory::class,
            'product_category_company',
            'products_company_id',
            'product_category_id'
        );
    }
}
