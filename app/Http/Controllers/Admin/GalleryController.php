<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class GalleryController extends Controller
{
    //types
    public function indexType()
    {
        $types = GalleryType::all('id', 'icon', 'name');
        return view('admin.gallery.type', compact('types'));
    }

    public function addType(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $type = new GalleryType();
        $type->name = $request->name;
        $type->icon = $request->hasFile('icon')
            ? $request->icon->store('uploads/gallery/' . Carbon::now()->format('Y/m/d'))
            : '';
        $type->save();
        return redirect()->back()->with('message', 'Gallery Added Sucessfully');
    }

    public function editType(Request $request, GalleryType $type)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $type->name = $request->name;
        if ($request->hasFile('icon')) {
            $type->icon = $request->icon->store('uploads/gallery/' . Carbon::now()->format('Y/m/d'));
        }
        $type->save();
        return redirect()->back()->with('message', 'Gallery Updated Sucessfully');
    }

    public function delType(Request $request, GalleryType $type)
    {
        Gallery::where('gallery_type_id', $type->id)->delete();
        $type->delete();

        return redirect()->back()->with('message', 'Gallery Deleted Sucessfully');
    }

    //manage
    public function index(GalleryType $type)
    {
        return view('admin.gallery.index', compact('type'));
    }

    public function add(Request $request)
    {
        $data = [];
        if ($request->hasFile('images')) {
            $path = 'uploads/gallery/' . Carbon::now()->format('Y/m/d');
            $thumbpath = 'uploads/gallery/thumb/' . Carbon::now()->format('Y/m/d');
            foreach ($request->file('images') as $image) {
                $gallery = new Gallery();
                $gallery->file = $image->store($path);
                $gallery->gallery_type_id = $request->type;
                $gallery->save();

                try {
                    $filepath = public_path($gallery->file);
                    $img = Image::make($filepath);
                    $name = $thumbpath . '/' . basename($filepath);
                    $img->resize(250, 250, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                    File::ensureDirectoryExists(public_path($thumbpath), 0755);
                    $img->save(public_path($name));
                    @chmod(public_path($name), 0644);
                    $gallery->thumb = $name;
                    $gallery->save();
                } catch (\Throwable $th) {
                }
                array_push($data, $gallery);
            }
        }
        return response()->json($data);
    }

    public function del(Gallery $gallery)
    {
        $id = $gallery->id;
        $gallery->delete();
        return response()->json(['status' => true, 'id' => $id]);
    }
}
