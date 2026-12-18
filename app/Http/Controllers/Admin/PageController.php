<?php

namespace App\Http\Controllers\Admin;

use App\Data;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageUpload;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function index($type)
    {
        abort_unless(array_key_exists($type, Data::pageTypes), 404);
        $pages = DB::table('pages')->where('type', $type)->select(['id', 'title'])->get();
        $pageType = Data::pageTypes[$type];
        return view('admin.page.index', compact('type', 'pages', 'pageType'));
    }

    public function add($type, Request $request)
    {
        abort_unless(array_key_exists($type, Data::pageTypes), 404);
        $pageType = Data::pageTypes[$type];
        if ($request->getMethod() == "POST") {
            $request->validate([
                'title' => 'required',
            ]);
            $page = new Page();
            $page->title = $request->title;
            $page->short_desc = $request->short_desc ?? '';

            if (count($pageType[2]) > 0) {
                $data = [];
                foreach ($pageType[2] as $key => $descType) {
                    $data[$key] = $request->input($key) ?? "";
                }
                $page->desc = json_encode($data);
            } else {
                $page->desc = $request->desc ?? '';
            }
            $page->type = $type;

            if ($request->hasFile('photo')) {
                $page->image = $request->photo->store('uploads/page/' . Carbon::now()->format('Y/m/d'));
            } else {
                $page->image = '';
            }
            $page->save();

            $files = [];
            if ($request->filled('docs')) {
                foreach ($request->docs as $key => $doc) {
                    if ($request->hasFile('doc_image_' . $doc)) {
                        $d = new PageUpload();
                        $d->title = $request->input('doc_name_' . $doc) ?? '';
                        $d->file = $request->file('doc_image_' . $doc)->store('uploads/page/' . getIDPath($page->id));
                        $d->page_id = $page->id;
                        $d->save();
                        array_push($files, $d);
                    }
                }
            }
            $this->render($page->type);
            return redirect()->back()->with('message', "{$pageType[0]} Added Sucessfully");
        } else {
            return view('admin.page.add', compact('type', 'pageType'));
        }
    }

    public function edit(Page $page, Request $request)
    {
        abort_unless(array_key_exists($page->type, Data::pageTypes), 404);
        $pageType = Data::pageTypes[$page->type];
        if ($request->getMethod() == "POST") {
            $request->validate([
                'title' => 'required',
            ]);
            $page->title = $request->title;
            $page->short_desc = $request->short_desc ?? '';

            if (count($pageType[2]) > 0) {
                $data = [];
                foreach ($pageType[2] as $key => $descType) {
                    $data[$key] = $request->input($key) ?? "";
                }
                $page->desc = json_encode($data);
            } else {
                $page->desc = $request->desc ?? '';
            }

            if ($request->hasFile('photo')) {
                $page->image = $request->photo->store('uploads/page/' . Carbon::now()->format('Y/m/d'));
            }
            $page->save();

            $files = [];
            if ($request->filled('docs')) {
                foreach ($request->docs as $key => $doc) {
                    if ($request->hasFile('doc_image_' . $doc)) {
                        $d = new PageUpload();
                        $d->title = $request->input('doc_name_' . $doc) ?? '';
                        $d->file = $request->file('doc_image_' . $doc)->store('uploads/page/' . getIDPath($page->id));
                        $d->page_id = $page->id;
                        $d->save();
                        array_push($files, $d);
                    }
                }
            }
            $this->render($page->type);
            return redirect()->back()->with('message', "{$pageType[0]} Updated Sucessfully");
        } else {
            return view('admin.page.edit', compact('page', 'pageType'));
        }
    }

    public function del(Page $page)
    {
        $pageType = Data::pageTypes[$page->type];
        $page->delete();
        $this->render($page->type);
        return redirect()->back()->with('message', "{$pageType[0]} Deleted Sucessfully");
    }

    public function delDoc(Request $request)
    {
        $file = PageUpload::find($request->id);
        if ($file) {
            $file->delete();
        }
        return response()->json(['status' => true]);
    }

    public function render($type)
    {
        if ($type == 'not') {
            $notices = Page::where('type', 'not')->latest()->take(8)->get(['id', 'title', 'updated_at']);
            writeToBladeFile('front.cache.home.notice', view('theme1.pages.home.notice', compact('notices'))->render());
        }
    }
}
