<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class OptimizeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:optimize {--dry-run : Only simulate the optimization}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize existing images in storage/app/public/images/visit';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = storage_path('app/public/images/visit');
        if (!File::isDirectory($path)) {
            $this->error("Directory not found: $path");
            return 1;
        }

        $files = File::files($path);
        $manager = new ImageManager(new Driver());
        
        $totalFiles = count($files);
        $processed = 0;
        $skipped = 0;
        $errors = 0;
        $initialSize = 0;
        $finalSize = 0;

        $this->info("Found $totalFiles files in $path");
        
        $bar = $this->output->createProgressBar($totalFiles);
        $bar->start();

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());
            if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
                $skipped++;
                $bar->advance();
                continue;
            }

            try {
                $fileSize = $file->getSize();
                $initialSize += $fileSize;
                
                // Debug logging
                $this->info("Processing " . $file->getFilename() . " (" . round($fileSize/1024) . "KB)");

                $shouldOptimize = false;
                
                if ($fileSize > 500 * 1024) {
                    $shouldOptimize = true;
                } else {
                    try {
                         $image = $manager->read($file->getRealPath());
                         if ($image->width() > 1080) {
                             $shouldOptimize = true;
                         }
                    } catch (\Exception $e) {
                        $skipped++;
                        // $this->error("Failed to read " . $file->getFilename());
                        $bar->advance();
                        continue;
                    }
                }


                if ($shouldOptimize) {
                    if ($this->option('dry-run')) {
                        // Estimate savings (rough guess: 50% for big files)
                        $finalSize += $fileSize * 0.5; 
                    } else {
                        if (!isset($image)) {
                             $image = $manager->read($file->getRealPath());
                        }
                        
                        // Resize if needed
                        if ($image->width() > 1080) {
                            $image->scaleDown(width: 1080);
                        }
                        
                        // Save with 80% quality
                        $image->save($file->getRealPath(), quality: 80);
                        
                        // Update final size
                        clearstatcache();
                        $finalSize += filesize($file->getRealPath());
                    }
                    $processed++;
                } else {
                    $finalSize += $fileSize;
                    $skipped++;
                }
                
                // Cleanup
                if (isset($image)) {
                    unset($image);
                }

            } catch (\Throwable $e) {
                $errors++;
                $this->error("Error processing " . $file->getFilename() . ": " . $e->getMessage());
            }

            $bar->advance();
            
            if ($processed % 50 == 0) {
                gc_collect_cycles();
            }
        }

        $bar->finish();
        $this->newLine();

        $savedBytes = $initialSize - $finalSize;
        $savedMb = round($savedBytes / 1024 / 1024, 2);
        $initialMb = round($initialSize / 1024 / 1024, 2);
        
        $this->info("Optimization Complete.");
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Files', $totalFiles],
                ['Processed', $processed],
                ['Skipped/Unoptimized', $skipped],
                ['Errors', $errors],
                ['Initial Size', $initialMb . ' MB'],
                ['Estimated Savings', $savedMb . ' MB'],
            ]
        );
        
        if ($this->option('dry-run')) {
             $this->info("This was a DRY RUN. No files were modified.");
        }

        return 0;
    }
}
