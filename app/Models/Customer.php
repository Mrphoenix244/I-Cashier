<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'points',
        'is_active',
    ];

    /**
     * Type casting
     */
    protected $casts = [
        'points' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * =========================
     * RELATIONSHIPS
     * =========================
     */

    // 1 customer punya banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * =========================
     * SCOPES (POS HELPER)
     * =========================
     */

    // hanya customer aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // hanya customer tidak aktif
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * =========================
     * LOYALTY POINT SYSTEM
     * =========================
     */

    // tambah poin
    public function addPoints(int $points): void
    {
        $this->points += $points;
        $this->save();
    }

    // kurangi poin (redeem)
    public function deductPoints(int $points): void
    {
        $this->points = max(0, $this->points - $points);
        $this->save();
    }

    // cek poin cukup atau tidak
    public function hasPoints(int $points): bool
    {
        return $this->points >= $points;
    }

    /**
     * =========================
     * HELPER
     * =========================
     */

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
