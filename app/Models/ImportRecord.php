<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRecord extends Model
{

    const STATUS_SUCCESS = 1;
    const STATUS_FAILED = 2;
    
    protected $fillable = [
        'upload_id',
        'product_id',
        'status',
        'error_message'
    ];

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
