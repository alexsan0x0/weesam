<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Place extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id', 'name', 'name_ar', 'city', 'city_ar',
        'category', 'category_ar', 'lat', 'lng',
        'year_established', 'era', 'era_ar',
        'image', 'images', 'description', 'description_ar',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'year_established' => 'integer',
            'images' => 'array',
        ];
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'place_id', 'user_id');
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeSearch($query, ?string $search, ?string $category)
    {
        if ($category && $category !== 'all') {
            $query->whereRaw('LOWER(category) = LOWER(?)', [$category]);
        }

        if ($search) {
            $s = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($s) {
                $q->whereRaw('LOWER(name) LIKE ?', [$s])
                  ->orWhereRaw('LOWER(city) LIKE ?', [$s])
                  ->orWhereRaw('LOWER(description) LIKE ?', [$s])
                  ->orWhereRaw('LOWER(name_ar) LIKE ?', [$s]);
            });
        }

        return $query;
    }
}
