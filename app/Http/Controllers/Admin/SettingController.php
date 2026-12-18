<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /*
    *0 for image
    *1 for text
    */
    const Setting = [
        'top' => [
            "Header Setting", [
                ['tagline', 1],
                ['email', 1],
                ['phone', 1],
                ['name', 1],
                ['logo', 0],
                ['fabicon', 0],
            ]
        ],
        'social' => [
            "Social Links", [
                ['Facebook', 1],
                ['Twitter', 1],
                ['Instagram', 1],
                ['Youtube', 1],
                ['LinkedIN', 1],
            ]
        ],
        'copy' => [
            "CopyRight", [
                ['copyright', 1],
            ]
        ]
    ];

    public function index($type, Request $request)
    {
        abort_unless(array_key_exists($type, self::Setting), 404);
        $data = self::Setting[$type];
        $curdata = [];
        if ($request->getMethod() == "POST") {
            foreach ($data[1] as $key => $attr) {
                $k = $type . '_' . $attr[0];
                if ($attr[1] == 1) {
                    $s = setSetting($k, $request->input($k) ?? '', true);
                    $curdata[$attr[0]] = $s->value;
                } else {
                    if ($request->hasFile($k)) {
                        $s = setSetting($k, $request->file($k)->store('uploads/settings'), true);
                        $curdata[$attr[0]] = $s->value;
                    } else {
                        $curdata[$attr[0]] = getSetting($k, true) ?? '';
                    }
                }
            }

            if ($type == 'top') {
                writeToBladeFile('front.cache.menu', view('admin.menu.template')->render());
            } else {
                if (isset($data[2])) {
                    $path = resource_path($data[2]);
                    if (!file_exists(dirname($path))) {
                        mkdir(dirname($path), 0777, true);
                    }
                    file_put_contents($path, view('admin.setting.template.' . $type, compact('curdata'))->render());
                } else {
                    writeToBladeFile('front.layout.' . $type, view('admin.setting.template.' . $type, compact('curdata'))->render());
                }
            }
            return redirect()->back()->with('message', $data[0] . ' Saved Successfully');
        } else {
            return view('admin.setting.index', compact('data', 'type'));
        }
    }

    public function meta(Request $request)
    {
        if ($request->getMethod() == "GET") {
            $data = getSetting('meta') ?? ((object)([
                'desc' => '',
                'image' => '',
                'keyword' => '',
            ]));

            return view('admin.setting.meta', compact('data'));
        } else {
            $olddata = getSetting('meta') ?? ((object)([
                'desc' => '',
                'image' => '',
                'keyword' => '',
            ]));
            $data = [
                'desc' => $request->desc ?? '',
                'keyword' => $request->keyword ?? '',
                'image' => $request->hasFile('image') ? $request->image->store('uploads/settings') : $olddata->image
            ];
            setSetting('meta', $data);
            writeToBladeFile('theme1.includes.meta', view('admin.setting.template.meta')->render());

            return redirect()->back()->with('message', "Setting Saved Sucessfully");
        }
    }

    public function homepage(Request $request)
    {
        if ($request->getMethod() == "GET") {
            $data = getSetting('homepage') ?? ((object)([
                'program' => '',
                'why' => '',
                'event' => '',
                'news' => '',
                'about' => [],
                'about_title' => [],
            ]));
            $abouts = DB::table('pages')->where('type', 'about')->orWhere('type', 'msg')->select('id', 'title')->get();
            return view('admin.setting.homepage', compact('data', 'abouts'));
        } else {
            $about = [];
            if ($request->filled('about')) {
                foreach ($request->about as $key => $abt) {
                    $about['about_' . $abt] = [
                        'id' => $abt,
                        'title' => $request->filled('about_' . $abt) ? $request->input('about_' . $abt) : 'About Us'
                    ];
                }
            }
            $data = [
                'program' => $request->program ?? '',
                'why' => $request->why ?? '',
                'event' => $request->event ?? '',
                'news' => $request->news ?? '',
                'about' => $request->about ?? [],
                'about_title' => $about,
            ];
            setSetting('homepage', $data);
            return redirect()->back()->with('message', "Setting Saved Sucessfully");
        }
    }

    public function contact(Request $request)
    {
        if ($request->getMethod() == "GET") {
            $data = getSetting('contact') ?? ((object)([
                'map' => '',
                'email' => '',
                'phone' => '',
                'addr' => '',
                'others' => [],
            ]));
            return view('admin.setting.contact', compact('data'));
        } else {
            $others = [];
            if ($request->filled('others')) {
                foreach ($request->others as $key => $other) {
                    array_push($others, [
                        'name' => $request->input('name_' . $other) ?? '',
                        'phone' => $request->input('phone_' . $other) ?? '',
                        'designation' => $request->input('designation_' . $other) ?? '',
                        'email' => $request->input('email_' . $other) ?? '',
                    ]);
                }
            }
            $data = [
                'map' => $request->map ?? '',
                'email' => $request->email ?? '',
                'phone' => $request->phone ?? '',
                'addr' => $request->addr ?? '',
                'others' => $others
            ];
            setSetting('contact', $data);
            return redirect()->back()->with('message', "Setting Saved Sucessfully");
        }
    }
}
