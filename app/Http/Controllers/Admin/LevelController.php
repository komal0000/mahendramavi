<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LevelController extends Controller
{
    public function index()
    {
        $levels = Level::all();
        $employees = DB::table('employees')->select('id', 'name')->where('type', 0)->get();
        return view('admin.setting.level.index', compact('levels', 'employees'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        $level = new Level();
        $level->title = $request->title;
        $level->employee_id = $request->employee_id == -1 ? null : $request->employee_id;
        $level->save();
        return redirect()->back()
            ->with('message', (config('app.iscollage') ? "Program" : "Level") . ' Added Sucessfully');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'title' => 'required',
        ]);
        $level = Level::find($request->id);
        if (!$level) {
            abort(404);
        }
        $level->title = $request->title;
        $level->employee_id = $request->employee_id == -1 ? null : $request->employee_id;
        $level->save();
        return redirect()->back()->with('message', (config('app.iscollage') ? "Program" : "Level") . ' Updated Sucessfully');
    }

    public function delete(Request $request)
    {
        $level = Level::find($request->id);
        if (!$level) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }
        try {
            $level->delete();
            return response()->json(['status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => 'Cannot delete because records reference it.']);
        }
    }

    public function section(Level $level)
    {
        $employees = DB::table('employees')->select('id', 'name')->where('type', 0)->get();
        return view('admin.setting.level.section', compact('level', 'employees'));
    }

    public function sectionAdd(Request $request)
    {
        $request->validate([
            'level_id' => 'required|integer',
            'title' => 'required',
        ]);
        $section = new Section();
        $section->level_id = $request->level_id;
        $section->title = $request->title;
        $section->employee_id = $request->employee_id == -1 ? null : $request->employee_id;
        $section->save();
        return redirect()->back()
            ->with('message', (config('app.iscollage') ? "Semester" : "Section") . ' Added Sucessfully');
    }

    public function sectionUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'title' => 'required',
        ]);
        $section = Section::find($request->id);
        if (!$section) {
            abort(404);
        }
        $section->title = $request->title;
        $section->employee_id = $request->employee_id == -1 ? null : $request->employee_id;
        $section->save();
        return redirect()->back()->with('message', (config('app.iscollage') ? "Semester" : "Section") . ' Updated Sucessfully');
    }

    public function sectionDelete(Request $request)
    {
        $section = Section::find($request->id);
        if (!$section) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }
        try {
            $section->delete();
            return response()->json(['status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => 'Cannot delete because records reference it.']);
        }
    }
}
