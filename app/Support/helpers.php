<?php

if (! function_exists('media_url')) {
    /**
     * Cloudinary stores a full https URL. Local uploads store a relative path.
     */
    function media_url(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
