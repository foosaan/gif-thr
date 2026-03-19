<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'order'];

    // Photos/videos in this category
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('order');
    }

    // Scopes
    public function scopePhoto($query)
    {
        return $query->where('type', 'photo');
    }

    public function scopeVideo($query)
    {
        return $query->where('type', 'video');
    }

    // Helpers
    public function isPhoto(): bool
    {
        return $this->type === 'photo';
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }
}
