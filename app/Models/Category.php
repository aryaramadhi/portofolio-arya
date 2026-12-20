<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    // Relasi One-to-Many: 1 kategori memiliki banyak proyek
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}