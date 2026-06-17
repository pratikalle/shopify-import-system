<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'upload_id',
        'handle',
        'title',
        'body_html',
        'vendor',
        'product_type',
        'tags',
        'variant_sku',
        'variant_price',
        'variant_compare_at_price',
        'inventory_qty',
        'image_src',
        'image_alt_text',
        'shopify_product_id',
        'status',
        'published',
        'variant_requires_shipping',
        'variant_taxable',
        'variant_inventory_tracker',
        'variant_inventory_policy',
        'variant_fulfillment_service',
        'variant_weight',
        'variant_weight_unit',
        'image_position',
    ];

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }
}
