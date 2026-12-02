<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /**
     * Konstanta ukuran dan tipe produk durian.
     */
    public const SIZES = ['S', 'M', 'L'];
    public const TYPE_READY = 'ready';
    public const TYPE_PREORDER = 'preorder';
    public const TYPES = [self::TYPE_READY, self::TYPE_PREORDER];
    public const MIN_WEIGHT_GRAM = 100;
    public const MIN_PRICE = 1000;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'products';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'size',
        'est_weight_gram',
        'price',
        'stock',
        'type',
        'eta_text',
        'description',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'est_weight_gram' => 'integer',
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke CartItem.
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Relasi ke OrderItem.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke ulasan pembeli.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Dapatkan rata-rata rating bintang produk (skala 1-5).
     */
    public function getAverageRatingAttribute(): float
    {
        $avg = $this->relationLoaded('reviews')
            ? $this->reviews->avg('rating')
            : $this->reviews()->avg('rating');

        return $avg !== null ? round((float) $avg, 1) : 0.0;
    }

    /**
     * Dapatkan total jumlah ulasan produk.
     */
    public function getReviewCountAttribute(): int
    {
        return $this->relationLoaded('reviews')
            ? $this->reviews->count()
            : $this->reviews()->count();
    }

    /**
     * Batas harga minimal yang boleh ditawar pembeli (maksimal diskon tawar 15%).
     */
    public function getMinNegotiationPriceAttribute(): int
    {
        return (int) (round(($this->price * 0.85) / 5000) * 5000);
    }

    /**
     * Cek apakah tipe produk adalah ready stock.
     */
    public function isReady(): bool
    {
        return $this->type === 'ready';
    }

    /**
     * Cek apakah tipe produk adalah preorder.
     */
    public function isPreorder(): bool
    {
        return $this->type === 'preorder';
    }
}
