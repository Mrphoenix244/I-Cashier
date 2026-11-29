<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'product_name',
        'cost_price',
        'price',
        'quantity',
        'subtotal',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id')
            ->withTrashed()
            ->withDefault(function ($product, $item) {
                $product->title = $item->product_name ?? 'Produk sudah dihapus';
                $product->name = $item->product_name ?? 'Produk sudah dihapus';
                $product->sell_price = $item->price ?? 0;
                $product->buy_price = $item->cost_price ?? 0;
            });
    }

    public function getProfitAttribute()
    {
        return ((float) $this->price - (float) $this->cost_price) * (int) $this->quantity;
    }
}