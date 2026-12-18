<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = DB::table('sliders')->get();
        return view('admin.setting.slider.index', compact('sliders'));
    }

    public function add(Request $request)
    {
        if ($request->getMethod() == "POST") {
            $slider = new Slider();
            $slider->title = $request->title ?? '';
            $slider->subtitle = $request->subtitle ?? '';
            $slider->link_title = $request->link_title ?? '';
            $slider->fg = $request->fg;
            $slider->bg = $request->bg;
            $slider->image = $request->hasFile('image') ? $request->image->store('uploads/sliders') : '';
            if ($request->hasFile('mobile_image')) {
                $slider->mobile_image = $request->mobile_image->store('uploads/sliders');
            } else {
                $slider->mobile_image = $slider->image;
            }
            switch ($request->type) {
                case 3:
                    $slider->link = $request->extra_links ?? '#';
                    break;
                default:
                    $slider->link = $request->links ?? '#';
                    break;
            }
            $slider->save();
            $this->render();
            return redirect()->back()->with('message', 'Slider Added');
        } else {
            $pages = DB::table('pages')->select('id', 'type', 'title')->get();
            return view('admin.setting.slider.add', compact('pages'));
        }
    }

    public function del(Request $request, Slider $slider)
    {
        $slider->delete();
        $this->render();

        return redirect()->back()->with('message', 'Slider Deleted');
    }

    public function edit(Request $request, Slider $slider)
    {
        if ($request->getMethod() == "POST") {
            $slider->title = $request->title ?? '';
            $slider->subtitle = $request->subtitle ?? '';
            if ($request->hasFile('mobile_image')) {
                $slider->mobile_image = $request->mobile_image->store('uploads/sliders');
            }
            if ($request->hasFile('image')) {
                $slider->image = $request->image->store('uploads/sliders');
            }
            if ($request->has('change_link')) {
                $slider->link_title = $request->link_title ?? '';
                $slider->fg = $request->fg;
                $slider->bg = $request->bg;
                switch ($request->type) {
                    case 3:
                        $slider->link = $request->extra_links ?? '#';
                        break;
                    default:
                        $slider->link = $request->links ?? '#';
                        break;
                }
            }
            $slider->save();
            $this->render();
            return redirect()->back()->with('message', 'Slider Updated');
        } else {
            $pages = DB::table('pages')->select('id', 'type', 'title')->get();
            return view('admin.setting.slider.edit', compact('pages', 'slider'));
        }
    }

    private function render()
    {
        $sliders = DB::table('sliders')->get();
        writeToBladeFile('front.cache.home.slider', view('admin.setting.slider.template', compact('sliders'))->render());
    }
}
