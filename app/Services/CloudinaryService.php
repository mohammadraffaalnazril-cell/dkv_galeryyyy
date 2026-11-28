<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Illuminate\Http\UploadedFile;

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
     * Upload a file to Cloudinary and return the public URL.
     */
    public function upload(UploadedFile $file, string $folder = 'works'): string
    {
        // If Cloudinary is not configured, simply store the file locally and return its public path.
        if (is_null($this->cloudinary)) {
            $path = $file->store('public/' . $folder);
            // storage_path('app') returns the absolute base; we return a URL usable by media_url helper.
            return asset('storage/' . $folder . '/' . basename($path));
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

        // Return the Cloudinary secure URL as the "path"
        // We store the full URL so Storage::url() is not needed
        return $result['secure_url'];
    }

    /**
     * Delete a file from Cloudinary by its public_id extracted from the URL.
     */
    public function delete(string $url): void
    {
        // If Cloudinary is not configured, nothing to delete remotely.
        if (is_null($this->cloudinary)) {
            return;
        }

        // Extract public_id from full Cloudinary URL
        // e.g. https://res.cloudinary.com/cloud/image/upload/v123/dkv-gallery/works/abc.jpg
        // -> public_id = dkv-gallery/works/abc
        if (str_contains($url, 'cloudinary.com')) {
            preg_match('/\/upload\/(?:v\d+\/)?(.+)\.\w+$/', $url, $matches);
            if (!empty($matches[1])) {
                $this->cloudinary->uploadApi()->destroy($matches[1]);
            }
        }
    }
}
