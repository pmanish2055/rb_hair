<?php

namespace App\Http\Controllers\SuperAdmin\Video;

use App\Helpers\DbHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Video\VideoRequest;
use App\Models\Model\SuperAdmin\Video\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Kamaln7\Toastr\Facades\Toastr;

class VideoController extends Controller
{
    protected $imageController;

    public function __construct(ImageController $imageController)
    {
        $this->imageController = $imageController;
    }

    public function index()
    {
        $videos = Video::orderBy('order', 'asc')->orderByDesc('id')->paginate(20);
        $show_search = 'yes';

        return view('super-admin.video.index', compact('videos', 'show_search'));
    }

    public function create()
    {
        return view('super-admin.video.create');
    }

    public function store(VideoRequest $request)
    {
        $data = $request->except(['_token', 'video', 'thumbnail', 'remove_video', 'remove_thumbnail']);
        $data['order'] = DbHelper::nextSortOrder('videos');
        $data['video_file'] = null;
        $data['thumbnail'] = null;

        if ($data['source_type'] === 'file') {
            $data['video_url'] = null;
            if ($request->hasFile('video')) {
                $data['video_file'] = $this->saveVideoFile($request);
            }
        } else {
            $data['video_file'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->saveThumbnail($request);
        }

        if (Video::create($data)) {
            Toastr::success('Video added successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('video.index');
        }

        Toastr::error('Problem in adding video', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->back()->withInput();
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);

        return view('super-admin.video.edit', compact('video'));
    }

    public function update(VideoRequest $request, $id)
    {
        $video = Video::findOrFail($id);
        $data = $request->except(['_token', 'video', 'thumbnail', 'remove_video', 'remove_thumbnail']);
        $data['video_file'] = $video->video_file;
        $data['thumbnail'] = $video->thumbnail;

        if ($data['source_type'] === 'file') {
            $data['video_url'] = null;

            if ($request->boolean('remove_video') && !empty($video->video_file)) {
                $this->deleteVideoFile($video->video_file);
                $data['video_file'] = null;
            }
            if ($request->hasFile('video')) {
                if (!empty($video->video_file)) {
                    $this->deleteVideoFile($video->video_file);
                }
                $data['video_file'] = $this->saveVideoFile($request);
            }
        } else {
            if (!empty($video->video_file)) {
                $this->deleteVideoFile($video->video_file);
            }
            $data['video_file'] = null;
        }

        if ($request->boolean('remove_thumbnail') && !empty($video->thumbnail)) {
            $this->imageController->deleteImg('Video', $video->thumbnail);
            $data['thumbnail'] = null;
        }
        if ($request->hasFile('thumbnail')) {
            if (!empty($video->thumbnail)) {
                $this->imageController->deleteImg('Video', $video->thumbnail);
            }
            $data['thumbnail'] = $this->saveThumbnail($request);
        }

        if ($video->update($data)) {
            Toastr::success('Video updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('video.index');
        }

        Toastr::error('Problem in updating video', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('video.index');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);

        if (!empty($video->video_file)) {
            $this->deleteVideoFile($video->video_file);
        }
        if (!empty($video->thumbnail)) {
            $this->imageController->deleteImg('Video', $video->thumbnail);
        }

        $video->delete();

        Toastr::success('Video deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('video.index');
    }

    public function search()
    {
        $key = trim((string) request('key', ''));
        $videos = Video::where('title', 'LIKE', '%' . $key . '%')
            ->orderBy('order', 'asc')
            ->orderByDesc('id')
            ->paginate(20);
        $show_search = 'yes';

        return view('super-admin.video.index', compact('videos', 'show_search'));
    }

    protected function saveVideoFile(Request $request)
    {
        $file = $request->file('video');
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'video';
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = $baseName . '_' . time() . '.' . $extension;
        $directory = public_path('uploads/Video/video');

        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        $file->move($directory, $filename);

        return $filename;
    }

    protected function deleteVideoFile($fileName)
    {
        if (empty($fileName)) {
            return;
        }

        $path = public_path('uploads/Video/video/' . $fileName);
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    protected function saveThumbnail(Request $request)
    {
        $file = $request->file('thumbnail');
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'cover';
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = $baseName . '_' . time() . '.' . $extension;
        $directory = public_path('uploads/Video');

        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        $file->move($directory, $filename);

        try {
            $thumbnailDirectory = $directory . '/thumbnail';
            if (!file_exists($thumbnailDirectory)) {
                mkdir($thumbnailDirectory, 0777, true);
            }
            if (function_exists('ini_set')) {
                @ini_set('memory_limit', '256M');
            }
            $image = Image::make($directory . '/' . $filename);
            if ($image->width() > 1600 || $image->height() > 1600) {
                $image->resize(1600, 1600, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }
            $image->fit(900, 1125)->save($thumbnailDirectory . '/' . $filename);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Video thumbnail generation failed for ' . $filename . ': ' . $e->getMessage());
            // Keep the original upload; frontend falls back to it if the thumbnail is missing.
        }

        return $filename;
    }
}
