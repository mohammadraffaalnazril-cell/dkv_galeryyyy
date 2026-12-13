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

        return asset('storage/' . ltrim($path, '/'));
    }
}

if (! function_exists('media_thumb_url')) {
    /**
     * Return an optimized thumbnail URL (Cloudinary auto-resize or local path).
     */
    function media_thumb_url(?string $path, int $width = 720): string
    {
        $url = media_url($path);
        if ($url === '') {
            return '';
        }

        if (str_contains($url, 'res.cloudinary.com') && str_contains($url, '/image/upload/')) {
            return str_replace('/image/upload/', "/image/upload/w_{$width},c_limit,q_auto,f_auto/", $url);
        }

        return $url;
    }
}
