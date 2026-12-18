<?php

namespace App\Http\Controllers;

use App\Models\Caste;
use App\Models\Category;
use App\Models\Religion;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function caste(Request $request)
    {
        if ($request->getMethod() == "POST") {
            if ($request->type == 1) {
                $request->validate(['name' => 'required']);
                $caste = new Caste();
                $caste->name = $request->name;
                $caste->save();
                return redirect()->back()->with('message', 'Caste Saved Sucessfully');
            } elseif ($request->type == 2) {
                $request->validate(['id' => 'required|integer', 'name' => 'required']);
                $caste = Caste::find($request->id);
                if (!$caste) {
                    abort(404);
                }
                $caste->name = $request->name;
                $caste->save();
                return redirect()->back()->with('message', 'Caste Saved Sucessfully');
            } elseif ($request->type == 3) {
                $caste = Caste::find($request->id);
                if (!$caste) {
                    return response('not found', 404);
                }
                try {
                    $caste->delete();
                    return response('ok');
                } catch (\Throwable $th) {
                    return response('Cannot delete caste in use', 422);
                }
            }
        } else {
            $data = Caste::all();
            return view('admin.setting.data.caste', compact('data'));
        }
    }

    public function category(Request $request)
    {
        if ($request->getMethod() == "POST") {
            if ($request->type == 1) {
                $request->validate(['name' => 'required']);
                $category = new Category();
                $category->name = $request->name;
                $category->desc = $request->desc;
                $category->reserved = $request->reserved ?? 0;
                $category->save();
                return redirect()->back()->with('message', 'Category Saved Sucessfully');
            } elseif ($request->type == 2) {
                $request->validate(['id' => 'required|integer', 'name' => 'required']);
                $category = Category::find($request->id);
                if (!$category) {
                    abort(404);
                }
                $category->name = $request->name;
                $category->desc = $request->desc;
                $category->reserved = $request->reserved ?? 0;
                $category->save();
                return redirect()->back()->with('message', 'Category Saved Sucessfully');
            } elseif ($request->type == 3) {
                $category = Category::find($request->id);
                if (!$category) {
                    return response('not found', 404);
                }
                try {
                    $category->delete();
                    return response('ok');
                } catch (\Throwable $th) {
                    return response('Cannot delete category in use', 422);
                }
            }
        } else {
            $data = Category::all();
            return view('admin.setting.data.category', compact('data'));
        }
    }

    public function religion(Request $request)
    {
        if ($request->getMethod() == "POST") {
            if ($request->type == 1) {
                $request->validate(['name' => 'required']);
                $religion = new Religion();
                $religion->name = $request->name;
                $religion->save();
                return redirect()->back()->with('message', 'Religion Saved Sucessfully');
            } elseif ($request->type == 2) {
                $request->validate(['id' => 'required|integer', 'name' => 'required']);
                $religion = Religion::find($request->id);
                if (!$religion) {
                    abort(404);
                }
                $religion->name = $request->name;
                $religion->save();
                return redirect()->back()->with('message', 'Religion Saved Sucessfully');
            } elseif ($request->type == 3) {
                $religion = Religion::find($request->id);
                if (!$religion) {
                    return response('not found', 404);
                }
                try {
                    $religion->delete();
                    return response('ok');
                } catch (\Throwable $th) {
                    return response('Cannot delete religion in use', 422);
                }
            }
        } else {
            $data = Religion::all();
            return view('admin.setting.data.religion', compact('data'));
        }
    }
}
