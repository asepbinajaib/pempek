<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MenuItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'integer',
        'old_price' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * URL gambar menu: mendukung URL eksternal maupun file hasil upload admin.
     */
    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return '';
        }

        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        // URL relatif: tetap benar di localhost (127.0.0.1:8000), vhost Laragon, maupun domain hosting,
        // tanpa bergantung pada APP_URL.
        return '/storage/' . ltrim($this->image, '/');
    }
}
