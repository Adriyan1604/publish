<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MobileApp extends Model
{
    use HasFactory;

    /**
     * Karena tabel di database bernama `apps`
     */
    protected $table = 'apps';

    /**
     * Field yang boleh diisi mass assignment
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'apk_version',
        'apk_path',
        'downloads_count',
    ];

    /**
     * Default value jika null di DB
     */
    protected $attributes = [
        'downloads_count' => 0,
    ];

    /**
     * Relasi: satu aplikasi punya banyak review
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'app_id');
    }

    /**
     * Ambil rata-rata rating (float, 1 angka di belakang koma)
     */
    public function averageRating(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1);
    }

    /**
     * Total jumlah review
     */
    public function reviewsCount(): int
    {
        return $this->reviews()->count();
    }

    /**
     * Statistik bar rating (1–5)
     * Dipakai untuk progress bar di landing page
     */
    public function ratingBars(): array
    {
        return $this->reviews()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->toArray();
    }
}
