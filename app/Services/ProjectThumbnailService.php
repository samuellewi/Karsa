<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class ProjectThumbnailService
{
    private string $baseUrl;
    private string $secretKey;
    private string $bucket;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            (string) config('services.supabase.url'),
            '/'
        ) . '/storage/v1';

        $this->secretKey = (string) config(
            'services.supabase.secret_key'
        );

        $this->bucket = (string) config(
            'services.supabase.project_bucket'
        );
    }

    // Validate Storage Configuration
    private function ensureConfigured(): void
    {
        if (
            !filled(config('services.supabase.url')) ||
            !filled($this->secretKey) ||
            !filled($this->bucket)
        ) {
            throw new RuntimeException(
                'Project thumbnail storage configuration is incomplete.'
            );
        }
    }

    // Generate Unique Thumbnail Path
    public function generateImagePath(UploadedFile $file): string
    {
        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => throw new RuntimeException(
                'Unsupported project thumbnail format.'
            ),
        };

        return 'thumbnails/' . Str::uuid() . '.' . $extension;
    }

    // Validate Cloud Thumbnail Path
    public static function isCloudPath(?string $path): bool
    {
        return $path !== null && preg_match(
            '/\Athumbnails\/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.(jpg|png)\z/i',
            $path
        ) === 1;
    }

    // Upload Thumbnail to Supabase
    public function uploadImage(
        UploadedFile $file,
        string $path
    ): string {
        $this->ensureConfigured();

        if (!self::isCloudPath($path)) {
            throw new RuntimeException(
                'Invalid project thumbnail path.'
            );
        }

        $mimeType = $file->getMimeType();

        if (!in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
            throw new RuntimeException(
                'Unsupported project thumbnail format.'
            );
        }

        if ($file->getSize() > 2048 * 1024) {
            throw new RuntimeException(
                'Project thumbnail must not exceed 2 MB.'
            );
        }

        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException(
                'Unable to read project thumbnail.'
            );
        }

        $response = Http::withHeaders([
            'apikey' => $this->secretKey,
            'x-upsert' => 'false',
        ])
            ->connectTimeout(10)
            ->timeout(30)
            ->withBody($contents, $mimeType)
            ->post(
                $this->baseUrl . '/object/' .
                $this->bucket . '/' . $path
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Project thumbnail upload failed. HTTP status: ' .
                $response->status()
            );
        }

        return $path;
    }

    // Delete Thumbnail from Supabase
    public function deleteImage(string $path): void
    {
        $this->ensureConfigured();

        if (!self::isCloudPath($path)) {
            throw new RuntimeException(
                'Invalid project thumbnail path.'
            );
        }

        $response = Http::withHeaders([
            'apikey' => $this->secretKey,
        ])
            ->connectTimeout(10)
            ->timeout(30)
            ->delete(
                $this->baseUrl . '/object/' . $this->bucket,
                [
                    'prefixes' => [$path],
                ]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Project thumbnail deletion failed. HTTP status: ' .
                $response->status()
            );
        }
    }

    // Generate Public Thumbnail URL
    public function publicUrl(string $path): string
    {
        if (!self::isCloudPath($path)) {
            throw new RuntimeException(
                'Invalid project thumbnail path.'
            );
        }

        return $this->baseUrl . '/object/public/' .
            $this->bucket . '/' . $path;
    }
}
