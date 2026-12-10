<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProfileImageController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'type' => [
                'required',
                'in:avatar,cover',
            ],
        ]);

        $user = auth()->user();

        $supabaseUrl = config('services.supabase.url');
        $secretKey = config('services.supabase.secret_key');
        $bucket = config('services.supabase.profile_bucket');

        // Check Supabase configuration.
        if (!$supabaseUrl || !$secretKey || !$bucket) {
            Log::error('Profile image storage configuration is incomplete.');

            return back()->withErrors([
                'image' => 'Storage configuration is incomplete.',
            ]);
        }

        $type = $validated['type'];
        $file = $request->file('image');

        $folder = $type === 'avatar' ? 'avatars' : 'covers';

        $extension = $file->extension();

        $path = $folder . '/' . $user->id . '-' .
            Str::uuid() . '.' . $extension;

        $mimeType = $file->getMimeType();

        try {
            // Upload image to Supabase Storage.
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $secretKey,
                'apikey' => $secretKey,
                'Content-Type' => $mimeType,
                'x-upsert' => 'false',
            ])->withBody(
                file_get_contents($file->getRealPath()),
                $mimeType
            )->post(
                rtrim($supabaseUrl, '/') .
                '/storage/v1/object/' . $bucket . '/' . $path
            );

            if (!$response->successful()) {
                Log::error('Profile image upload failed.', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'type' => $type,
                ]);

                return back()->withErrors([
                    'image' => 'Upload failed. Please try again.',
                ]);
            }

            $column = $type === 'avatar' ? 'avatar' : 'cover_image';

            $oldPath = $user->{$column};

            // Update database after successful upload.
            $user->update([
                $column => $path,
            ]);

            // Delete previous image after successful update.
            if ($oldPath) {
                $deleteResponse = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $secretKey,
                    'apikey' => $secretKey,
                ])->delete(
                    rtrim($supabaseUrl, '/') .
                    '/storage/v1/object/' . $bucket,
                    [
                        'prefixes' => [$oldPath],
                    ]
                );

                if (!$deleteResponse->successful()) {
                    Log::warning('Old profile image deletion failed.', [
                        'status' => $deleteResponse->status(),
                        'response' => $deleteResponse->body(),
                    ]);
                }
            }

            return back()->with(
                'success',
                ucfirst($type) . ' updated successfully.'
            );

        } catch (\Throwable $e) {
            Log::error('Profile image exception.', [
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'image' => 'An unexpected error occurred during upload.',
            ]);
        }
    }
}
