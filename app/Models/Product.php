<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'barcode',
        'title',
        'slug',
        'image',
        'description',
        'buy_price',
        'sell_price',
        'stock',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'image_url',
        'profit',
    ];

    // =========================
    // RELATION
    // =========================
    public function category()
    {
        return $this->belongsTo(Category::class);
    }



    // =========================
    // ACCESSOR
    // =========================
    public function getImageUrlAttribute()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/default.png');
    }

    public function getProfitAttribute()
    {
        return (int) $this->sell_price - (int) $this->buy_price;
    }


    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class, 'product_id');
    }
}
