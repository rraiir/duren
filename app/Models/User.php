<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'address',
        'password',
        'role_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke CartItem (keranjang).
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Relasi ke Order (pesanan).
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relasi ke daftar alamat pembeli.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(BuyerAddress::class);
    }

    /**
     * Dapatkan alamat utama pembeli.
     */
    public function primaryAddress()
    {
        return $this->hasOne(BuyerAddress::class)->where('is_primary', true);
    }

    /**
     * Relasi ke ulasan yang pernah dibuat pembeli.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Relasi ke Role pengguna.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Filter pengguna berdasarkan nama peran pada tabel roles.
     */
    public function scopeRoleName(Builder $query, string $roleName): Builder
    {
        return $query->whereHas('role', function (Builder $q) use ($roleName) {
            $q->where('name', $roleName);
        });
    }

    /**
     * Cek apakah user memiliki peran tertentu.
     */
    public function hasRole(string $roleName): bool
    {
        $this->loadMissing('role');

        return $this->role?->name === $roleName;
    }

    /**
     * Cek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    /**
     * Cek apakah user adalah pembeli.
     */
    public function isBuyer(): bool
    {
        return $this->hasRole(Role::BUYER);
    }
}
