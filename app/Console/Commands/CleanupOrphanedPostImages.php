<?php

namespace App\Console\Commands;

use App\Services\PostImageCleanupGuard;
use App\Services\SupabaseStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class CleanupOrphanedPostImages extends Command
{
    protected $signature = 'posts:cleanup-images
                            {--delete : Delete eligible orphaned images}';

    protected $description =
        'Detect and clean up orphaned post images in Supabase Storage';

    private const MINIMUM_AGE_HOURS = 24;

    public function handle(
        PostImageCleanupGuard $guard
    ): int {
        $deleteMode = (bool) $this->option('delete');

        $cutoff = now()->subHours(
            self::MINIMUM_AGE_HOURS
        );

        $this->info('KARSA - Orphaned Post Image Recovery');

        $this->line(
            'Mode: ' . ($deleteMode ? 'DELETE' : 'DRY RUN')
        );

        $this->line(
            'Minimum image age: ' .
            self::MINIMUM_AGE_HOURS .
            ' hours'
        );

        $this->newLine();

        // Verify environment before accessing Storage
        try {
            $guard->ensureSafeEnvironment();

            $this->info('Environment safety check passed.');

        } catch (Throwable $exception) {

            Log::warning('Post image recovery blocked.', [
                'environment' => app()->environment(),
                'exception_type' => get_class($exception),
            ]);

            $this->error(
                'Recovery blocked: unsafe or unavailable environment.'
            );

            $this->warn(
                'Check the database and Storage configuration.'
            );

            $this->info(
                'No Storage operations were performed.'
            );

            return self::FAILURE;
        }

        try {
            // Resolve Storage service after safety verification
            $storage = app(SupabaseStorageService::class);

            $images = $storage->listPostImages();

            $totalImages = count($images);
            $validImages = 0;
            $recentOrphans = 0;
            $eligibleOrphans = [];
            $deletedImages = 0;

            $referencedPaths = [];

            // Find images referenced by the database
            foreach (
                array_chunk(
                    array_column($images, 'path'),
                    500
                ) as $paths
            ) {
                $references = DB::table('post_images')
                    ->whereIn('image_path', $paths)
                    ->pluck('image_path')
                    ->all();

                foreach ($references as $path) {
                    $referencedPaths[$path] = true;
                }
            }

            // Classify Storage images
            foreach ($images as $image) {
                $path = $image['path'];

                if (isset($referencedPaths[$path])) {
                    $validImages++;
                    continue;
                }

                $createdAt = Carbon::parse(
                    $image['created_at']
                );

                if ($createdAt->greaterThan($cutoff)) {
                    $recentOrphans++;
                    continue;
                }

                $eligibleOrphans[] = $path;
            }

            $this->info('Storage scan completed.');

            if (!empty($eligibleOrphans)) {
                $this->newLine();

                $this->warn('Eligible orphaned images:');

                foreach ($eligibleOrphans as $path) {
                    $this->line(' - ' . $path);
                }
            }

            // Delete only eligible and unreferenced images
            if ($deleteMode && !empty($eligibleOrphans)) {

                foreach (
                    array_chunk($eligibleOrphans, 100)
                    as $paths
                ) {
                    // Recheck environment before deletion
                    $guard->ensureSafeEnvironment();

                    // Recheck database references
                    $latestReferences = DB::table('post_images')
                        ->whereIn('image_path', $paths)
                        ->pluck('image_path')
                        ->all();

                    $safePaths = array_values(
                        array_diff(
                            $paths,
                            $latestReferences
                        )
                    );

                    if (empty($safePaths)) {
                        continue;
                    }

                    $storage->deleteImages($safePaths);

                    $deletedImages += count($safePaths);

                    Log::info(
                        'Orphaned post image deletion requested.',
                        [
                            'image_paths' => $safePaths,
                            'total' => count($safePaths),
                        ]
                    );
                }
            }

            $this->newLine();

            $this->table(
                ['Metric', 'Total'],
                [
                    [
                        'Storage images scanned',
                        $totalImages
                    ],
                    [
                        'Valid images',
                        $validImages
                    ],
                    [
                        'Recent orphaned images',
                        $recentOrphans
                    ],
                    [
                        'Eligible orphaned images',
                        count($eligibleOrphans)
                    ],
                    [
                        'Images submitted for deletion',
                        $deletedImages
                    ],
                ]
            );

            if (!$deleteMode) {
                $this->info(
                    'Dry run completed. No images were deleted.'
                );
            } else {
                $this->info(
                    'Orphaned image cleanup completed.'
                );
            }

            Log::info('Post image recovery completed.', [
                'mode' => $deleteMode ? 'delete' : 'dry-run',
                'total_images' => $totalImages,
                'valid_images' => $validImages,
                'recent_orphans' => $recentOrphans,
                'eligible_orphans' => count($eligibleOrphans),
                'deletion_requested' => $deletedImages,
            ]);

            return self::SUCCESS;

        } catch (Throwable $exception) {

            Log::error('Post image recovery failed.', [
                'exception_type' => get_class($exception),
            ]);

            $this->error(
                'Recovery stopped because an error occurred.'
            );

            $this->warn(
                'Check the Laravel log and Storage state before retrying.'
            );

            return self::FAILURE;
        }
    }
}
