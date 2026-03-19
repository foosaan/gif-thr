<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    protected $fillable = ['category_id', 'title', 'description', 'image_path', 'video_url', 'thumbnail_path', 'type', 'is_featured', 'order'];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Check if this is a Google Drive video
     */
    public function isGdriveVideo(): bool
    {
        return $this->type === 'video' && !empty($this->video_url);
    }

    /**
     * Extract Google Drive file ID from various URL formats
     */
    public static function extractGdriveFileId(?string $url): ?string
    {
        if (empty($url)) return null;

        // Format: https://drive.google.com/file/d/FILE_ID/view
        if (preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return $matches[1];
        }

        // Format: https://drive.google.com/open?id=FILE_ID
        if (preg_match('/[?&]id=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return $matches[1];
        }

        // Format: https://drive.google.com/uc?id=FILE_ID
        if (preg_match('/uc\?.*id=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Get Google Drive embed URL (for iframe)
     */
    public function getGdriveEmbedUrlAttribute(): ?string
    {
        $fileId = self::extractGdriveFileId($this->video_url);
        if (!$fileId) return null;

        return "https://drive.google.com/file/d/{$fileId}/preview";
    }

    /**
     * Get Google Drive thumbnail URL
     */
    public function getGdriveThumbnailAttribute(): ?string
    {
        $fileId = self::extractGdriveFileId($this->video_url);
        if (!$fileId) return null;

        return "https://lh3.googleusercontent.com/d/{$fileId}=w480";
    }

    /**
     * Full quality original image URL (for lightbox)
     */
    public function getImageUrlAttribute(): string
    {
        // For GDrive videos, return the embed URL
        if ($this->isGdriveVideo()) {
            return $this->gdrive_embed_url ?? '';
        }

        return asset('storage/' . $this->image_path);
    }

    /**
     * Optimized thumbnail URL (for gallery grid)
     * Falls back to original if no thumbnail
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_path) {
            return asset('storage/' . $this->thumbnail_path);
        }
        return $this->image_url;
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function isPhoto(): bool
    {
        return $this->type === 'photo';
    }
}
