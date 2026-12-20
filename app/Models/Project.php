<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'summary',
        'description',
        'thumbnail',
        'github_url',
        'demo_url',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    // Relasi BelongsTo: setiap proyek dimiliki oleh 1 kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi Many-to-Many: 1 proyek menggunakan banyak teknologi
    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }

    // Menggunakan 'slug' sebagai parameter default URL (misal: /projects/aplikasi-web)
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}