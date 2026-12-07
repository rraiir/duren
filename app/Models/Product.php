<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /**
     * Konstanta ukuran dan tipe produk durian.
     */
    public const TYPE_READY = 'ready';
    public const TYPE_PREORDER = 'preorder';
    public const TYPES = [self::TYPE_READY, self::TYPE_PREORDER];
    public const MIN_WEIGHT_GRAM = 100;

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
        'category_id',
        'name',
        'size',
        'est_weight_gram',
        'price',
        'price_per_kg',
        'is_weight_confirmed',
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
            'price_per_kg' => 'integer',
            'is_weight_confirmed' => 'boolean',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke Category durian.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeAvailableForSale(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_weight_confirmed', true);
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
        return $this->type === self::TYPE_READY;
    }

    /**
     * Cek apakah tipe produk adalah preorder.
     */
    public function isPreorder(): bool
    {
        return $this->type === self::TYPE_PREORDER;
    }

    /**
     * Dapatkan URL foto studio asli sesuai varietas durian.
     */
    public function getPhotoUrlAttribute(): string
    {
        $name = strtolower((string) $this->name);

        if (str_contains($name, 'prigi')) {
            return asset('images/durian/petruk-jepara.jpg');
        }
        if (str_contains($name, 'sigaluh')) {
            return asset('images/durian/bawor-banyumas.jpg');
        }
        if (str_contains($name, 'montong')) {
            return asset('images/durian/montong-parigi.jpg');
        }
        if (str_contains($name, 'musang')) {
            return asset('images/durian/musang-king.jpg');
        }
        if (str_contains($name, 'black') || str_contains($name, 'hitam') || str_contains($name, 'ochee')) {
            return asset('images/durian/black-thorn.jpg');
        }
        if (str_contains($name, 'bawor')) {
            return asset('images/durian/bawor-banyumas.jpg');
        }
        if (str_contains($name, 'petruk')) {
            return asset('images/durian/petruk-jepara.jpg');
        }

        return asset('images/durian/montong-parigi.jpg');
    }

    /**
     * Ringkasan label berat dalam kg yang mudah dibaca pembeli.
     */
    public function getFormattedWeightAttribute(): string
    {
        $kg = rtrim(rtrim(number_format($this->est_weight_gram / 1000, 3, ',', '.'), '0'), ',');

        return $kg . ' kg';
    }

    public static function sizeForWeightGram(int $weight): string
    {
        return match (true) {
            $weight < 1500 => 'S',
            $weight < 2500 => 'M',
            default => 'L',
        };
    }
}
