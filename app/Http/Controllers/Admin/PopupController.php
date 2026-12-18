<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Popup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PopupController extends Controller
{
    public function index()
    {
        $popups = DB::table('popups')->get();
        return view('admin.setting.popup.index', compact('popups'));
    }

    public function add(Request $request)
    {
        if ($request->getMethod() == "POST") {
            $popup = new Popup();
            $popup->image = $request->hasFile('image') ? $request->image->store('uploads/popups') : '';
            if ($request->hasFile('mobile_image')) {
                $popup->mobile_image = $request->mobile_image->store('uploads/popups');
            } else {
                $popup->mobile_image = $popup->image;
            }
            $popup->links = $this->linksFromRequest($request);
            $popup->url = $this->firstLinkUrl($popup->links) ?? $request->url;
            $popup->save();
            $this->render();
            return redirect()->back()->with('message', 'Popup Added');
        } else {
            return view('admin.setting.popup.add');
        }
    }

    public function del(Request $request, Popup $popup)
    {
        $popup->delete();
        $this->render();

        return redirect()->back()->with('message', 'Popup Deleted');
    }

    public function edit(Request $request, Popup $popup)
    {
        if ($request->getMethod() == "POST") {
            if ($request->hasFile('image')) {
                $popup->image = $request->image->store('uploads/popups');
            }
            if ($request->hasFile('mobile_image')) {
                $popup->mobile_image = $request->mobile_image->store('uploads/popups');
            }
            $popup->links = $this->linksFromRequest($request);
            $popup->url = $this->firstLinkUrl($popup->links) ?? $request->url;

            $popup->save();
            $this->render();
            return redirect()->back()->with('message', 'Popup Updated');
        } else {
            return view('admin.setting.popup.edit', compact('popup'));
        }
    }

    public function status(Popup $popup, $status)
    {
        $popup->active = $status;
        $popup->save();
        $this->render();

        return redirect()->back()->with('message', 'Popup ' . ($status == 1 ? 'Activated' : 'Deactivated'));
    }

    /**
     * Normalise the submitted popup links into a JSON string.
     * Accepts either a JSON string or an array of {title,url} rows.
     */
    private function linksFromRequest(Request $request): ?string
    {
        $links = $request->input('links');

        if (is_string($links)) {
            $decoded = json_decode($links, true);
            $links = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($links)) {
            $links = [];
        }

        $clean = [];

        foreach ($links as $link) {
            if (!is_array($link)) {
                continue;
            }

            $url = trim((string) ($link['url'] ?? ''));

            if ($url === '') {
                continue;
            }

            $title = trim((string) ($link['title'] ?? ''));

            $clean[] = [
                'title' => $title !== '' ? $title : 'View In Detail',
                'url' => $url,
            ];
        }

        return $clean === [] ? null : json_encode($clean);
    }

    /**
     * First link URL, kept in the legacy `url` column for backwards compatibility.
     */
    private function firstLinkUrl(?string $links): ?string
    {
        if (!$links) {
            return null;
        }

        $decoded = json_decode($links, true);

        return is_array($decoded) && isset($decoded[0]['url']) ? $decoded[0]['url'] : null;
    }

    public function render()
    {
        $popup = DB::table('popups')->where('active', 1)->first();
        writeToBladeFile('front.cache.popup', view('admin.setting.popup.template', compact('popup'))->render());
    }
}
