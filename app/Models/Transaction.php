<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'customer_id',
        'customer_name',
        'invoice_number',
        'total',
        'paid',
        'change',
        'payment_method',
        'status',
        'transaction_date',
    ];

    public function items()
    {
        return $this->hasMany(\App\Models\TransactionItem::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }
 
}
