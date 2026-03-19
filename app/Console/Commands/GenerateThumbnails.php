<?php

namespace App\Console\Commands;

use App\Models\Photo;
use App\Helpers\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class GenerateThumbnails extends Command
{
    protected $signature = 'photos:generate-thumbnails';
    protected $description = 'Generate optimized thumbnails for existing photos that do not have one';

    public function handle()
    {
        $photos = Photo::where('type', 'photo')
            ->whereNull('thumbnail_path')
            ->get();

        if ($photos->isEmpty()) {
            $this->info('All photos already have thumbnails!');
            return 0;
        }

        $this->info("Generating thumbnails for {$photos->count()} photos...");
        $bar = $this->output->createProgressBar($photos->count());

        $generated = 0;
        $skipped = 0;

        foreach ($photos as $photo) {
            $fullPath = Storage::disk('public')->path($photo->image_path);

            if (!file_exists($fullPath)) {
                $this->warn("\n  Skipped: {$photo->image_path} (file not found)");
                $skipped++;
                $bar->advance();
                continue;
            }

            // Get image info
            $imageInfo = @getimagesize($fullPath);
            if (!$imageInfo) {
                $skipped++;
                $bar->advance();
                continue;
            }

            [$origWidth, $origHeight, $type] = $imageInfo;

            // Skip if already small
            if ($origWidth <= 1200) {
                $skipped++;
                $bar->advance();
                continue;
            }

            // Generate thumbnail manually (since we don't have UploadedFile)
            $thumbPath = $this->createThumbnail($fullPath, $photo->image_path, $origWidth, $origHeight, $type);

            if ($thumbPath) {
                $photo->update(['thumbnail_path' => $thumbPath]);
                $generated++;
            } else {
                $skipped++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Done! Generated: {$generated}, Skipped: {$skipped}");

        return 0;
    }

    private function createThumbnail(string $sourcePath, string $originalPath, int $origWidth, int $origHeight, int $type): ?string
    {
        try {
            $maxWidth = 1200;
            $quality = 90;

            $ratio = $maxWidth / $origWidth;
            $newWidth = $maxWidth;
            $newHeight = (int)($origHeight * $ratio);

            $source = match ($type) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG => imagecreatefrompng($sourcePath),
                IMAGETYPE_WEBP => imagecreatefromwebp($sourcePath),
                default => null,
            };

            if (!$source) return null;

            $thumb = imagecreatetruecolor($newWidth, $newHeight);

            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                imagealphablending($thumb, false);
                imagesavealpha($thumb, true);
            }

            imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            $thumbFilename = 'thumb_' . basename($originalPath);
            $thumbDir = 'thumbnails';
            $thumbDirPath = Storage::disk('public')->path($thumbDir);

            if (!file_exists($thumbDirPath)) {
                mkdir($thumbDirPath, 0755, true);
            }

            if ($type === IMAGETYPE_PNG) {
                $thumbPath = $thumbDir . '/' . pathinfo($thumbFilename, PATHINFO_FILENAME) . '.png';
                imagepng($thumb, Storage::disk('public')->path($thumbPath), 6);
            } else {
                $thumbPath = $thumbDir . '/' . pathinfo($thumbFilename, PATHINFO_FILENAME) . '.jpg';
                imagejpeg($thumb, Storage::disk('public')->path($thumbPath), $quality);
            }

            imagedestroy($source);
            imagedestroy($thumb);

            return $thumbPath;
        } catch (\Exception $e) {
            return null;
        }
    }
}
