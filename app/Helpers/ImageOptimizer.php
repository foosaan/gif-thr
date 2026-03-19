<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    /**
     * Generate an optimized thumbnail for gallery display.
     * Keeps original untouched for full-quality lightbox view.
     *
     * @param UploadedFile $file
     * @param string $originalPath - path as stored in storage
     * @param int $maxWidth - max thumbnail width (px)
     * @param int $quality - JPEG quality (1-100)
     * @return string|null - thumbnail storage path or null if failed
     */
    public static function generateThumbnail(
        UploadedFile $file,
        string $originalPath,
        int $maxWidth = 1200,
        int $quality = 90
    ): ?string {
        try {
            $extension = strtolower($file->getClientOriginalExtension());
            $supportedFormats = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($extension, $supportedFormats)) {
                return null;
            }

            $sourcePath = Storage::disk('public')->path($originalPath);

            // Get image info
            $imageInfo = getimagesize($sourcePath);
            if (!$imageInfo) return null;

            [$origWidth, $origHeight, $type] = $imageInfo;

            // Skip if already small enough
            if ($origWidth <= $maxWidth) {
                return null; // no thumbnail needed, original is small enough
            }

            // Calculate new dimensions (maintain aspect ratio)
            $ratio = $maxWidth / $origWidth;
            $newWidth = $maxWidth;
            $newHeight = (int)($origHeight * $ratio);

            // Create source image
            $source = match ($type) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG => imagecreatefrompng($sourcePath),
                IMAGETYPE_WEBP => imagecreatefromwebp($sourcePath),
                default => null,
            };

            if (!$source) return null;

            // Create thumbnail
            $thumb = imagecreatetruecolor($newWidth, $newHeight);

            // Preserve transparency for PNG/WebP
            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                imagealphablending($thumb, false);
                imagesavealpha($thumb, true);
            }

            // Resize with high quality resampling
            imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            // Generate thumbnail filename
            $thumbFilename = 'thumb_' . basename($originalPath);
            $thumbDir = 'thumbnails';
            $thumbPath = $thumbDir . '/' . $thumbFilename;
            $thumbFullPath = Storage::disk('public')->path($thumbPath);

            // Ensure directory exists
            if (!file_exists(Storage::disk('public')->path($thumbDir))) {
                mkdir(Storage::disk('public')->path($thumbDir), 0755, true);
            }

            // Save thumbnail as JPEG for best size/quality ratio
            // (except PNG with transparency)
            if ($type === IMAGETYPE_PNG) {
                $thumbPath = $thumbDir . '/' . pathinfo($thumbFilename, PATHINFO_FILENAME) . '.png';
                $thumbFullPath = Storage::disk('public')->path($thumbPath);
                imagepng($thumb, $thumbFullPath, 6); // compression level 6 (0-9)
            } else {
                // Save as JPEG with high quality
                $thumbPath = $thumbDir . '/' . pathinfo($thumbFilename, PATHINFO_FILENAME) . '.jpg';
                $thumbFullPath = Storage::disk('public')->path($thumbPath);
                imagejpeg($thumb, $thumbFullPath, $quality);
            }

            // Free memory
            imagedestroy($source);
            imagedestroy($thumb);

            return $thumbPath;
        } catch (\Exception $e) {
            return null;
        }
    }
}
