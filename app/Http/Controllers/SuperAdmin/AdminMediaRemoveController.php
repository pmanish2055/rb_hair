<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ImageController;
use App\Models\Model\SuperAdmin\Banner\Banner;
use App\Models\Model\SuperAdmin\Banner\SectionBanner;
use App\Models\Model\SuperAdmin\Blog\Blog;
use App\Models\Model\SuperAdmin\Career\Career;
use App\Models\Model\SuperAdmin\Destination\Destination;
use App\Models\Model\SuperAdmin\Gallery\Gallery;
use App\Models\Model\SuperAdmin\HomepageSection;
use App\Models\Model\SuperAdmin\Page\Page;
use App\Models\Model\SuperAdmin\Product\Product;
use App\Models\Model\SuperAdmin\Product\ProductCategory;
use App\Models\Model\SuperAdmin\Service\Service;
use App\Models\Model\SuperAdmin\Service\ServiceCategory;
use App\Models\Model\SuperAdmin\Team\Team;
use App\Models\Model\SuperAdmin\Testimonial\Testimonial;
use App\Models\Model\SuperAdmin\User\User;
use App\Models\Model\SuperAdmin\Video\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Immediate media removal from admin previews (the × button).
 *
 * Detaches the file from one record and updates the database right
 * away. The physical file is deleted only when no other record
 * still references it (guard columns are checked across the table).
 */
class AdminMediaRemoveController extends Controller
{
    protected $imageController;

    public function __construct(ImageController $imageController)
    {
        $this->imageController = $imageController;
    }

    protected function registry()
    {
        $imageField = function ($folder, $guard = ['image']) {
            return ['column' => 'image', 'type' => 'image', 'folder' => $folder, 'guard' => $guard];
        };

        return [
            'homepage-section' => ['model' => HomepageSection::class, 'fields' => [
                'image' => ['column' => 'image', 'type' => 'path', 'folder' => 'HomeSection', 'guard' => ['image']],
            ]],
            'section-banner' => ['model' => SectionBanner::class, 'fields' => [
                'image' => ['column' => 'image', 'type' => 'image', 'folder' => 'SectionBanner', 'guard' => ['image', 'mobile_image']],
                'mobile_image' => ['column' => 'mobile_image', 'type' => 'file', 'folder' => 'SectionBanner', 'guard' => ['image', 'mobile_image']],
            ]],
            'banner' => ['model' => Banner::class, 'fields' => [
                'image' => $imageField('Banner'),
                'video' => ['column' => 'video', 'type' => 'video', 'dir' => 'uploads/Banner/video/', 'guard' => ['video']],
            ]],
            'video' => ['model' => Video::class, 'fields' => [
                'video_file' => ['column' => 'video_file', 'type' => 'video', 'dir' => 'uploads/Video/video/', 'guard' => ['video_file']],
                'thumbnail' => ['column' => 'thumbnail', 'type' => 'image', 'folder' => 'Video', 'guard' => ['thumbnail']],
            ]],
            'product' => ['model' => Product::class, 'fields' => ['image' => $imageField('Product')]],
            'team' => ['model' => Team::class, 'fields' => ['image' => $imageField('Team')]],
            'testimonial' => ['model' => Testimonial::class, 'fields' => ['image' => $imageField('Testimonial')]],
            'service' => ['model' => Service::class, 'fields' => ['image' => $imageField('Service')]],
            'user' => ['model' => User::class, 'fields' => ['image' => $imageField('User')]],
            'page' => ['model' => Page::class, 'fields' => [
                'image' => $imageField('Page'),
                'bgimage' => ['column' => 'bgimage', 'type' => 'bgpath', 'dir' => 'uploads/Page/bg/', 'guard' => ['bgimage']],
            ]],
            'blog' => ['model' => Blog::class, 'fields' => ['image' => $imageField('Blog')]],
            'career' => ['model' => Career::class, 'fields' => ['image' => $imageField('Career')]],
            'destination' => ['model' => Destination::class, 'fields' => ['image' => $imageField('Destination')]],
            'product-category' => ['model' => ProductCategory::class, 'fields' => ['image' => $imageField('ProductCategory')]],
            'service-category' => ['model' => ServiceCategory::class, 'fields' => ['image' => $imageField('ServiceCategory')]],
            'albums' => ['model' => Gallery::class, 'fields' => ['image' => $imageField('Albums')]],
        ];
    }

    public function remove(Request $request)
    {
        $entity = (string) $request->input('entity', '');
        $field = (string) $request->input('field', '');
        $id = $request->input('id');

        $registry = $this->registry();
        if (!isset($registry[$entity]['fields'][$field]) || empty($id)) {
            return response()->json(['success' => false, 'message' => 'Invalid media removal request.'], 422);
        }

        $config = $registry[$entity];
        $fieldConfig = $config['fields'][$field];
        $modelClass = $config['model'];

        $item = $modelClass::find($id);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Record not found.'], 404);
        }

        $column = $fieldConfig['column'];
        $value = $item->{$column};

        if (empty($value)) {
            return response()->json(['success' => true, 'message' => 'Already empty.']);
        }

        $item->{$column} = null;
        $item->save();

        $stillUsed = false;
        foreach ($fieldConfig['guard'] as $guardColumn) {
            if ($modelClass::where($guardColumn, $value)->where('id', '!=', $item->id)->exists()) {
                $stillUsed = true;
                break;
            }
        }

        if (!$stillUsed) {
            if ($fieldConfig['type'] === 'image') {
                $this->imageController->deleteImg($fieldConfig['folder'], basename($value));
            } elseif ($fieldConfig['type'] === 'path') {
                if (strpos($value, 'HomeSection/') === 0) {
                    $this->imageController->deleteImg('HomeSection', basename($value));
                }
            } elseif ($fieldConfig['type'] === 'video') {
                File::delete(public_path($fieldConfig['dir'] . basename($value)));
            } elseif ($fieldConfig['type'] === 'bgpath') {
                File::delete(public_path($fieldConfig['dir'] . basename($value)));
                File::delete(public_path('uploads/Page/thumbnail/' . basename($value)));
            } elseif ($fieldConfig['type'] === 'file') {
                File::delete(public_path('uploads/' . $fieldConfig['folder'] . '/' . basename($value)));
            }
        }

        return response()->json(['success' => true, 'message' => 'Media removed.']);
    }
}
