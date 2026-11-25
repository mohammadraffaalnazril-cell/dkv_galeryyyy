<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Illuminate\Http\UploadedFile;

class CloudinaryService
{
    protected Cloudinary $cloudinary;

    public function __construct()
    {
        Configuration::instance([
            'cloud' => [
                'cloud_name' => config('cloudinary.cloud_name'),
                'api_key'    => config('cloudinary.api_key'),
                'api_secret' => config('cloudinary.api_secret'),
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
