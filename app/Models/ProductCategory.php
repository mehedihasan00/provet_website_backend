<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends Model
{
    use SoftDeletes;

    protected $casts = [
        'status' => 'boolean',
    ];

    protected $guarded = [];

    public function companies() {
        return $this->belongsToMany(
            ProductsCompany::class,
            'product_category_company',
            'product_category_id',
            'products_company_id',
        );
    }
}
