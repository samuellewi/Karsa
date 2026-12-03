<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class SupabaseStorageService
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
            'services.supabase.bucket'
        );
    }

    // Prepare a unique image path
    public function generateImagePath(UploadedFile $file): string
    {
        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw new RuntimeException(
                'Unsupported image format.'
            ),
        };

        return 'posts/' . Str::uuid() . '.' . $extension;
    }

    // Upload image to Supabase Storage
    public function uploadImage(
        UploadedFile $file,
        string $path
    ): string {
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException(
                'Unable to read image file.'
            );
        }

        $response = Http::withHeaders([
            'apikey' => $this->secretKey,
            'x-upsert' => 'false',
        ])
            ->connectTimeout(10)
            ->timeout(30)
            ->withBody($contents, $file->getMimeType())
            ->post(
                $this->baseUrl . '/object/' .
                $this->bucket . '/' . $path
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Image upload failed. HTTP status: ' .
                $response->status()
            );
        }

        return $path;
    }

    // Delete images from Supabase Storage
    public function deleteImages(array $paths): void
    {
        if (empty($paths)) {
            return;
        }

        $response = Http::withHeaders([
            'apikey' => $this->secretKey,
        ])
            ->connectTimeout(10)
            ->timeout(30)
            ->delete(
                $this->baseUrl . '/object/' . $this->bucket,
                [
                    'prefixes' => array_values($paths),
                ]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Image deletion failed. HTTP status: ' .
                $response->status()
            );
        }
    }

    // List post images with pagination
    public function listPostImages(): array
    {
        $images = [];
        $limit = 100;
        $offset = 0;

        do {

            $response = Http::withHeaders([
                'apikey' => $this->secretKey,
            ])
                ->connectTimeout(10)
                ->timeout(30)
                ->post(
                    $this->baseUrl . '/object/list/' .
                    $this->bucket,
                    [
                        'prefix' => 'posts',
                        'limit' => $limit,
                        'offset' => $offset,
                        'sortBy' => [
                            'column' => 'name',
                            'order' => 'asc',
                        ],
                    ]
                );

            if (!$response->successful()) {
                throw new RuntimeException(
                    'Unable to list post images. HTTP status: ' .
                    $response->status()
                );
            }

            $items = $response->json();

            if (!is_array($items) || !array_is_list($items)) {
                throw new RuntimeException(
                    'Invalid storage response.'
                );
            }

            foreach ($items as $item) {

                if (!is_array($item)) {
                    throw new RuntimeException(
                        'Invalid storage object.'
                    );
                }

                // Skip folders and incomplete objects
                if (
                    empty($item['id']) ||
                    empty($item['name']) ||
                    empty($item['created_at'])
                ) {
                    continue;
                }

                // Only include generated post image filenames
                if (!preg_match(
                    '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.(jpg|jpeg|png|webp)$/i',
                    $item['name']
                )) {
                    continue;
                }

                $path = 'posts/' . $item['name'];

                $images[$path] = [
                    'path' => $path,
                    'created_at' => $item['created_at'],
                ];
            }

            $offset += count($items);

        } while (count($items) === $limit);

        return array_values($images);
    }
}
