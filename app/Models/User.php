<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

// Spatie
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * ================================
     * CUSTOM SCOPES (OPSIONAL POS)
     * ================================
     */

    // hanya user aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // hanya user nonaktif
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * ================================
     * HELPER POS
     * ================================
     */

    // cek apakah user aktif
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    // override supaya user nonaktif tidak bisa login (opsional)
    public function getIsActiveAttribute($value): bool
    {
        return (bool) $value;
    }
}
