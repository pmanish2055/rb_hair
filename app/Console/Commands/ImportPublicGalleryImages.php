<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Model\SuperAdmin\Albums\Albums;
use App\Models\Model\SuperAdmin\Gallery\Gallery;
use Illuminate\Support\Str;

class ImportPublicGalleryImages extends Command
{
    protected $signature = 'gallery:import-public {--album=Salon Gallery} {--dry-run}';
    protected $description = 'Import existing public/uploads/Gallery images into albums/galleries tables (backend) if missing';

    public function handle()
    {
        $albumTitle = $this->option('album');
        $dry = (bool) $this->option('dry-run');
        $dir = public_path('uploads/Gallery');
        $thumbDir = public_path('uploads/Gallery/thumbnail');

        if (!is_dir($dir)) {
            $this->error('Directory not found: ' . $dir);
            return 1;
        }

        $files = collect(scandir($dir))
            ->filter(function ($f) use ($dir) {
                if (in_array($f, ['.', '..', 'thumbnail'])) return false;
                $path = $dir . DIRECTORY_SEPARATOR . $f;
                if (!is_file($path)) return false;
                return preg_match('/\.(jpe?g|png|webp|gif)$/i', $f);
            })
            ->values();

        if ($files->isEmpty()) {
            $this->warn('No image files found in public/uploads/Gallery.');
            return 0;
        }

        $album = Albums::where('title', $albumTitle)->first();
        if (!$album) {
            if ($dry) {
                $this->line("[dry-run] Would create album: {$albumTitle}");
            } else {
                $album = Albums::create([
                    'title' => $albumTitle,
                    'status' => 'active',
                    'content' => 'Photos from RB Hair & Beauty Lounge.',
                    'order' => (int) (Albums::max('order') ?? 0) + 1,
                ]);
                $this->info("Created album: {$album->title} (ID {$album->id})");
            }
        } else {
            $this->info("Using existing album: {$album->title} (ID {$album->id})");
        }

        $added = 0; $skipped = 0;
        foreach ($files as $file) {
            $exists = Gallery::where('image', $file)->exists();
            if ($exists) { $skipped++; continue; }

            if (!is_dir($thumbDir) && !$dry) {
                @mkdir($thumbDir, 0755, true);
            }
            $thumbPath = $thumbDir . DIRECTORY_SEPARATOR . $file;
            $srcPath = $dir . DIRECTORY_SEPARATOR . $file;
            if (!file_exists($thumbPath) && !$dry) {
                @copy($srcPath, $thumbPath);
            }

            $title = Str::of(pathinfo($file, PATHINFO_FILENAME))
                ->replace(['_', '-'], ' ')
                ->replaceMatches('/\s+\d{8,}$/', '')
                ->trim()
                ->title()
                ->limit(60, '')
                ->toString();
            if ($title === '' || preg_match('/^(Img|Dsc|Whatsapp)/i', $title)) {
                $title = 'RB Hair & Beauty Lounge';
            }

            if ($dry) {
                $this->line("[dry-run] Would import: {$file}");
                $added++;
                continue;
            }

            Gallery::create([
                'album_id' => $album ? $album->id : null,
                'title' => $title,
                'image' => $file,
                'status' => 'active',
                'order' => (int) (Gallery::max('order') ?? 0) + 1,
            ]);
            $added++;
        }

        $this->info("Done. Imported: {$added}, skipped(existing): {$skipped}, total files: {$files->count()}.");
        if ($dry) $this->warn('Dry run only. Re-run without --dry-run to import.');
        return 0;
    }
}
