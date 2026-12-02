<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use phpDocumentor\Reflection\Types\Null_;

class ImageController extends Controller
{
    public  function saveImg(Request $request,$folder_name,$width, $height)
    {
        $filenamewithextension = $request->file('image')->getClientOriginalName();
        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $request->file('image')->getClientOriginalExtension();
        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        $image=$request->file('image')->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($image->getPathname());
        $img->resize($width, $height);
        $path = sprintf('%s/thumbnail/%s', $image->getPath(), $image->getFilename());
        $directory = sprintf('%s/thumbnail', $image->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public  function saveBGImg(Request $request,$folder_name,$width, $height)
    {
        $filenamewithextension = $request->file('bgimage')->getClientOriginalName();
        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $request->file('bgimage')->getClientOriginalExtension();
        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        $bgimage=$request->file('bgimage')->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($bgimage->getPathname());
        $img->resize($width, $height);
        $path = sprintf('%s/bg/%s', $bgimage->getPath(), $bgimage->getFilename());
        $directory = sprintf('%s/bg', $bgimage->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public  function saveGallery($file=NULL,$folder_name,$width, $height)
    {
        $filenamewithextension =$file->getClientOriginalName();
        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $file->getClientOriginalExtension();
        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        $image=$file->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($image->getPathname());
        $img->fit($width, $height);
        $path = sprintf('%s/thumbnail/%s', $image->getPath(), $image->getFilename());
        $directory = sprintf('%s/thumbnail', $image->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public  function saveFooterImg(Request $request,$folder_name,$width, $height)
    {
        $filenamewithextension = $request->file('header_logo')->getClientOriginalName();

        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $request->file('header_logo')->getClientOriginalExtension();

        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        //Upload File
        $image=$request->file('header_logo')->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($image->getPathname());
        $img->fit($width, $height);
        $path = sprintf('%s/thumbnail/%s', $image->getPath(), $image->getFilename());
        $directory = sprintf('%s/thumbnail', $image->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public  function saveBrochureImg(Request $request,$folder_name,$width, $height)
    {
        $filenamewithextension = $request->file('brochure')->getClientOriginalName();

        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $request->file('brochure')->getClientOriginalExtension();

        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        //Upload File
        $image=$request->file('brochure')->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($image->getPathname());
        $img->resize($width, $height);
        $path = sprintf('%s/thumbnail/%s', $image->getPath(), $image->getFilename());
        $directory = sprintf('%s/thumbnail', $image->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public  function saveIsoImg(Request $request,$folder_name,$width, $height)
    {
        $filenamewithextension = $request->file('fav_icon')->getClientOriginalName();

        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $request->file('fav_icon')->getClientOriginalExtension();

        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        //Upload File
        $image=$request->file('fav_icon')->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($image->getPathname());
        $img->fit($width, $height);
        $path = sprintf('%s/thumbnail/%s', $image->getPath(), $image->getFilename());
        $directory = sprintf('%s/thumbnail', $image->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public  function saveNavImg(Request $request,$folder_name,$width, $height)
    {
        $filenamewithextension = $request->file('nav_icon')->getClientOriginalName();

        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $request->file('nav_icon')->getClientOriginalExtension();

        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        $image=$request->file('nav_icon')->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($image->getPathname());
        $img->fit($width, $height);
        $path = sprintf('%s/thumbnail/%s', $image->getPath(), $image->getFilename());
        $directory = sprintf('%s/thumbnail', $image->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public  function saveAnyImg(Request $request,$folder_name,$imageName,$width,$height)
    {
        $filenamewithextension = $request->file($imageName)->getClientOriginalName();
        //get filename without extension
        $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);

        //get file extension
        $extension = $request->file($imageName)->getClientOriginalExtension();

        //filename to store
        $filenametostore = $filename.'_'.time().'.'.$extension;

        //Upload File
        $image=$request->file($imageName)->move('uploads/'.$folder_name, $filenametostore);
        $img = Image::make($image->getPathname());
        $img->fit($width, $height);
        $path = sprintf('%s/thumbnail/%s', $image->getPath(), $image->getFilename());
        $directory = sprintf('%s/thumbnail', $image->getPath());
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $img->save($path);
        return $filenametostore;
    }
    public function deleteImg($folder_name,$file_name)
    {
        File::delete(public_path('uploads/'.$folder_name.'/'.$file_name));
        File::delete(public_path('uploads/'.$folder_name.'/thumbnail/'.$file_name));
    }
}
