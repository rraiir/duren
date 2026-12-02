<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    /**
     * Konstanta artikel.
     */
    public const MAX_TITLE_LENGTH = 150;
    public const MAX_SUMMARY_LENGTH = 255;
    public const MAX_COVER_KB = 2048;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'articles';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'summary',
        'cover_path',
        'body',
        'is_published',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Dapatkan URL gambar sampul artikel (upload admin maupun foto editorial bawaan).
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_path) {
            if (str_starts_with($this->cover_path, 'images/') || str_starts_with($this->cover_path, '/images/')) {
                return asset(ltrim($this->cover_path, '/'));
            }
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->cover_path)) {
                return asset('storage/' . $this->cover_path);
            }
        }

        $title = strtolower((string) $this->title);
        if (str_contains($title, 'musang') || str_contains($title, 'hitam')) {
            return asset('images/articles/artikel-musang-duri-hitam.jpg');
        }
        if (str_contains($title, 'simpan') || str_contains($title, 'kualitas')) {
            return asset('images/articles/artikel-simpan-durian.jpg');
        }
        if (str_contains($title, 'garansi') || str_contains($title, 'unboxing')) {
            return asset('images/articles/artikel-garansi-unboxing.jpg');
        }

        return asset('images/articles/artikel-memilih-matang.jpg');
    }
}
