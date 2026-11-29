<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Product;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'slug',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // =========================
    // RELATION: PRODUCTS
    // =========================
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // =========================
    // SCOPE: ACTIVE CATEGORY
    // =========================
    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    // =========================
    // ACCESSOR
    // =========================
    public function getStatusLabelAttribute()
    {
        return $this->is_active ? 'Aktif' : 'Nonaktif';
    }
}
