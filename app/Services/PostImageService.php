<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class PostImageService
{
    // Retrieve an image from private Supabase Storage
    public function getImage(string $path): Response
    {
        $baseUrl = rtrim(
            (string) config('services.supabase.url'),
            '/'
        );

        $secretKey = (string) config(
            'services.supabase.secret_key'
        );

        $bucket = (string) config(
            'services.supabase.bucket'
        );

        $encodedPath = implode(
            '/',
            array_map('rawurlencode', explode('/', $path))
        );

        return Http::withHeaders([
            'apikey' => $secretKey,
        ])
            ->connectTimeout(10)
            ->timeout(30)
            ->withOptions([
                'allow_redirects' => false,
            ])
            ->get(
                $baseUrl
                . '/storage/v1/object/authenticated/'
                . rawurlencode($bucket)
                . '/'
                . $encodedPath
            );
    }
}
