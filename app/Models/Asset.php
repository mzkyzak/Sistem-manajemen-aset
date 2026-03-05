<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_code',
        'name',
        'category_id',
        'location',
        'condition',
        'status',
        'purchase_date',
        'notes'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
