<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'title',
        'type',
        'start_date',
        'end_date',
        'content',
        'file_path',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'content' => 'array',
    ];

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'sales' => 'Penjualan',
            'stock' => 'Stok',
            'profit' => 'Rugi Laba',
            default => ucfirst($this->type ?? '-'),
        };
    }

    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopePeriod(Builder $query, string $start, string $end): Builder
    {
        return $query->whereBetween('start_date', [$start, $end]);
    }

    public function isSales(): bool
    {
        return $this->type === 'sales';
    }

    public function isStock(): bool
    {
        return $this->type === 'stock';
    }

    public function isProfit(): bool
    {
        return $this->type === 'profit';
    }
}