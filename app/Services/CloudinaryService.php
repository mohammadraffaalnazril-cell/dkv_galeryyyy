<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CloudinaryService
{
    protected ?Cloudinary $cloudinary = null;

    public function __construct()
    {
        $cloudName = config('cloudinary.cloud_name');
        $apiKey    = config('cloudinary.api_key');
        $apiSecret = config('cloudinary.api_secret');

        // If any credential is missing, disable Cloudinary to avoid configuration exception.
        // Treat placeholder demo credentials as missing to avoid runtime exception.
        if (empty($cloudName) || empty($apiKey) || empty($apiSecret) || $cloudName === 'demo' || $apiKey === '1234567890' || $apiSecret === 'abcdefg12345') {
            $this->cloudinary = null;
            return;
        }

        Configuration::instance([
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key'    => $apiKey,
                'api_secret' => $apiSecret,
            ],
            'url' => [
                'secure' => true,
            ],
        ]);

        $this->cloudinary = new Cloudinary();
    }

    /**
     * Upload a file to Cloudinary (or local public disk) and return its URL/path.
     */
    public function upload(UploadedFile $file, string $folder = 'works'): string
    {
        if (is_null($this->cloudinary)) {
            return $file->store($folder, 'public');
        }

        $result = $this->cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder'          => 'dkv-gallery/' . $folder,
                'resource_type'   => 'auto',
                'transformation'  => [
                    ['quality' => 'auto', 'fetch_format' => 'auto'],
                ],
            ]
        );

        return $result['secure_url'];
    }

    /**
     * Generate a lightweight JPEG thumbnail for local uploads to speed up gallery grids.
     * Returns null when Cloudinary is active (Cloudinary handles on-the-fly resizing) or GD is unavailable.
     */
    public function createLocalThumbnail(UploadedFile $file, string $folder = 'works/thumbs', int $maxWidth = 720): ?string
    {
        if (! is_null($this->cloudinary) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $realPath = $file->getRealPath();
        if (! $realPath || ! is_readable($realPath)) {
            return null;
        }

        $raw = @file_get_contents($realPath);
        if ($raw === false) {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            return null;
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        if ($origW <= 0 || $origH <= 0) {
            imagedestroy($src);
            return null;
        }

        $targetW = min($origW, $maxWidth);
        $targetH = (int) round($origH * ($targetW / $origW));

        $dst = imagecreatetruecolor($targetW, $targetH);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

        ob_start();
        imagejpeg($dst, null, 80);
        $jpegData = ob_get_clean();

        imagedestroy($dst);
        imagedestroy($src);

        if (! $jpegData) {
            return null;
        }

        $thumbPath = trim($folder, '/') . '/' . Str::random(40) . '.jpg';
        Storage::disk('public')->put($thumbPath, $jpegData);

        return $thumbPath;
    }

    /**
     * Delete a file from Cloudinary or local public disk.
     */
    public function delete(?string $url): void
    {
        if (empty($url) || str_starts_with($url, 'sample_')) {
            return;
        }

        if (is_null($this->cloudinary)) {
            if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
                Storage::disk('public')->delete($url);
            }

            return;
        }

        if (str_contains($url, 'cloudinary.com')) {
            preg_match('/\/upload\/(?:v\d+\/)?(.+)\.\w+$/', $url, $matches);
            if (! empty($matches[1])) {
                $this->cloudinary->uploadApi()->destroy($matches[1]);
            }
        }
    }
}
