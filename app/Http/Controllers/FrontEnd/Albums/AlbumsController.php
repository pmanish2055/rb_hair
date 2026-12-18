<?php

namespace App\Http\Controllers\FrontEnd\Albums;

use App\Helpers\TreeHelper;
use App\Models\Model\SuperAdmin\Albums\Albums;
use App\Models\Model\SuperAdmin\Gallery\Gallery;
use App\Models\Model\SuperAdmin\Seo\Seo;
use App\Models\Model\SuperAdmin\Video\Video;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;

class AlbumsController extends Controller
{
    public function index()
    {
        $data['albums'] = Albums::with(['gallery' => function ($query) {
                $query->where('status', 'active')->orderBy('order', 'asc')->orderBy('id', 'desc');
            }])
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();

        $data['albums']->each(function ($album) {
            $album->setRelation('gallery', $album->gallery->filter(function ($item) {
                return preg_match('/\.(jpe?g|png|webp|gif)$/i', (string) ($item->image ?? ''));
            })->values());
        });

        $data['model'] = Seo::where('slug', 'albums')->first();
        if ($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }

        // nav details
        $data['nav'] = $nav = TreeHelper::getNav('albums');
        $data['bredcrumb'] = "Gallery";

        $images = Gallery::where('status', 'active')
            ->orderBy('order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $images = $images->filter(function ($item) {
            return preg_match('/\.(jpe?g|png|webp|gif)$/i', (string) ($item->image ?? ''));
        })->values();

        // Fallback: if DB gallery is empty, use existing public gallery files so images still show.
        if ($images->isEmpty()) {
            $dir = public_path('uploads/Gallery');
            $files = [];
            if (is_dir($dir)) {
                foreach (scandir($dir) as $f) {
                    if ($f === '.' || $f === '..' || $f === 'thumbnail') continue;
                    $path = $dir . DIRECTORY_SEPARATOR . $f;
                    if (is_file($path) && preg_match('/\.(jpe?g|png|webp|gif)$/i', $f)) {
                        $files[] = $f;
                    }
                }
            }
            // Prefer nicer/larger-looking known files first, then rest.
            usort($files, function ($a, $b) {
                $score = function ($n) {
                    $s = 0; $ln = strtolower($n);
                    if (strpos($ln, 'img_') === 0) $s += 5;
                    if (preg_match('/\.(jpe?g)$/', $ln)) $s += 1;
                    return $s;
                };
                return $score($b) <=> $score($a) ?: strcmp($a, $b);
            });
            $images = collect($files)->map(function ($file) {
                $title = preg_replace('/[_-]+/', ' ', pathinfo($file, PATHINFO_FILENAME));
                $title = preg_replace('/\s+\d{8,}$/', '', $title);
                $title = trim($title);
                if ($title === '' || preg_match('/^(img|dsc|whatsapp)/i', $title)) $title = 'RB Hair & Beauty Lounge';
                return (object) [
                    'image' => $file,
                    'title' => ucwords(strtolower($title)),
                    'album_id' => 0,
                    'status' => 'active',
                ];
            })->values();
        }

        $data['images'] = $images;

        $data['videos'] = collect();
        if (Schema::hasTable('videos')) {
            $data['videos'] = Video::where('status', 'active')
                ->orderBy('order', 'asc')
                ->orderByDesc('id')
                ->take(20)
                ->get();
        }

        return view('front-end.albums.index', $data);
    }
}
