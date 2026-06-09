<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Convert an uploaded image to WebP, resize to max 900px on the longest side,
     * store it on the 'public' disk and return the relative path.
     *
     * @param  UploadedFile  $file
     * @param  string        $directory  e.g. 'products/images'
     * @param  int           $maxDim     max width or height in pixels
     * @param  int           $quality    WebP quality 0-100
     * @return string  path relative to the 'public' storage disk
     */
    public function storeAsWebp(
        UploadedFile $file,
        string $directory,
        int $maxDim = 900,
        int $quality = 82
    ): string {
        $source = $this->createGdImage($file);

        [$origW, $origH] = [$source->width, $source->height];

        [$newW, $newH] = $this->scaleDimensions($origW, $origH, $maxDim);

        $canvas = imagecreatetruecolor($newW, $newH);

        // Preserve transparency for PNG sources
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);

        imagecopyresampled($canvas, $source->resource, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        // Capture WebP bytes via output buffer — avoids Windows path issues
        ob_start();
        imagewebp($canvas, null, $quality);
        $webpData = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source->resource);

        if (!$webpData) {
            throw new \RuntimeException('imagewebp() produced no output. Check GD WebP support.');
        }

        $relativePath = $directory . '/' . Str::uuid() . '.webp';
        Storage::disk('public')->put($relativePath, $webpData);

        return $relativePath;
    }

    /**
     * Compress raw image bytes (any common format) to WebP and store them on
     * the 'public' disk under a deterministic filename. Used by seeders.
     *
     * @return string|null  relative path on success, null on failure
     */
    public function storeBytesAsWebp(
        string $bytes,
        string $relativePath,
        int $maxDim = 800,
        int $quality = 78
    ): ?string {
        $resource = @imagecreatefromstring($bytes);
        if ($resource === false) return null;

        $origW = imagesx($resource);
        $origH = imagesy($resource);
        [$newW, $newH] = $this->scaleDimensions($origW, $origH, $maxDim);

        $canvas = imagecreatetruecolor($newW, $newH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);

        imagecopyresampled($canvas, $resource, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        ob_start();
        imagewebp($canvas, null, $quality);
        $webpData = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($resource);

        if (!$webpData) return null;

        Storage::disk('public')->put($relativePath, $webpData);
        return $relativePath;
    }

    /** Create a GD resource from any common image format */
    private function createGdImage(UploadedFile $file): object
    {
        $path = $file->getRealPath();
        $mime = (string) $file->getMimeType();

        // GD does not support HEIC/HEIF (default iPhone format) or AVIF on most builds.
        // Catch this up front with a useful message instead of silently failing.
        if (str_contains($mime, 'heic') || str_contains($mime, 'heif')) {
            throw new \RuntimeException(
                'Formati HEIC nuk mbeshtetet. Konvertojeni imazhin ne JPEG ose PNG ne telefon, pastaj provoni perseri.'
            );
        }

        $resource = match (true) {
            str_contains($mime, 'jpeg'), str_contains($mime, 'jpg') => @imagecreatefromjpeg($path),
            str_contains($mime, 'png')                              => @imagecreatefrompng($path),
            str_contains($mime, 'webp')                             => @imagecreatefromwebp($path),
            str_contains($mime, 'gif')                              => @imagecreatefromgif($path),
            str_contains($mime, 'bmp')                              => @imagecreatefrombmp($path),
            default                                                 => @imagecreatefromstring((string) file_get_contents($path)),
        };

        // Last-resort: try imagecreatefromstring — handles some less common formats GD knows about.
        if ($resource === false) {
            $resource = @imagecreatefromstring((string) file_get_contents($path));
        }

        if ($resource === false) {
            throw new \RuntimeException("Imazhi nuk u lexua dot (mime: {$mime}). Provo nje JPEG ose PNG.");
        }

        return (object) [
            'resource' => $resource,
            'width'    => imagesx($resource),
            'height'   => imagesy($resource),
        ];
    }

    /** Scale dimensions keeping aspect ratio, capped at $maxDim on the longest side */
    private function scaleDimensions(int $w, int $h, int $max): array
    {
        if ($w <= $max && $h <= $max) {
            return [$w, $h];
        }

        if ($w >= $h) {
            return [$max, (int) round($h * $max / $w)];
        }

        return [(int) round($w * $max / $h), $max];
    }
}
