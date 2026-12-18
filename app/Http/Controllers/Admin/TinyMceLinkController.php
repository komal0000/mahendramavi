<?php

namespace App\Http\Controllers\Admin;

use App\Data;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Faq;
use App\Models\GalleryType;
use App\Models\Page;
use App\Models\Team;
use App\Models\TeamType;
use Illuminate\Http\Request;

/**
 * Internal-link picker data for the TinyMCE "Internal Link" button:
 * searchable site pages (single pages + listing pages) as absolute URLs.
 */
class TinyMceLinkController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $contains = function ($query, $column) use ($q) {
            if ($q !== '') {
                $query->where($column, 'like', '%' . $q . '%');
            }
            return $query;
        };

        $groups = [];

        $pages = $contains(Page::query()->orderBy('title'), 'title')->limit(50)->get(['id', 'title']);
        if ($pages->isNotEmpty()) {
            $groups[] = ['label' => 'Pages', 'items' => $pages->map(fn ($p) => [
                'title' => $p->title, 'url' => route('page', $p->id),
            ])->values()];
        }

        $pageTypes = collect(Data::pageTypes)
            ->map(fn ($v, $key) => ['title' => ($v[1] ?? $v[0] ?? $key) . ' (list)', 'url' => route('page.type', $key)])
            ->filter(fn ($i) => $q === '' || str_contains(strtolower($i['title']), strtolower($q)))
            ->values();
        if ($pageTypes->isNotEmpty()) {
            $groups[] = ['label' => 'Page Lists', 'items' => $pageTypes];
        }

        $members = $contains(Team::query()->orderBy('name'), 'name')->limit(50)->get(['id', 'name']);
        if ($members->isNotEmpty()) {
            $groups[] = ['label' => 'Team Members', 'items' => $members->map(fn ($m) => [
                'title' => $m->name, 'url' => route('team.single', $m->id),
            ])->values()];
        }

        $teamTypes = $contains(TeamType::query()->orderBy('name'), 'name')->limit(50)->get(['id', 'name']);
        if ($teamTypes->isNotEmpty()) {
            $groups[] = ['label' => 'Teams', 'items' => $teamTypes->map(fn ($t) => [
                'title' => $t->name, 'url' => route('team', $t->id),
            ])->values()];
        }

        $events = $contains(Event::query()->orderBy('title'), 'title')->limit(50)->get(['id', 'title']);
        if ($events->isNotEmpty()) {
            $groups[] = ['label' => 'Events', 'items' => $events->map(fn ($e) => [
                'title' => $e->title, 'url' => route('event', $e->id),
            ])->values()];
        }

        $galleries = $contains(GalleryType::query()->orderBy('name'), 'name')->limit(50)->get(['id', 'name']);
        if ($galleries->isNotEmpty()) {
            $groups[] = ['label' => 'Galleries', 'items' => $galleries->map(fn ($g) => [
                'title' => $g->name, 'url' => route('gallery', $g->id),
            ])->values()];
        }

        $faqs = $contains(Faq::query()->orderBy('q'), 'q')->limit(50)->get(['id', 'q']);
        if ($faqs->isNotEmpty()) {
            $groups[] = ['label' => 'FAQs', 'items' => $faqs->map(fn ($f) => [
                'title' => $f->q, 'url' => route('faq', $f),
            ])->values()];
        }

        $staticPages = [
            ['title' => 'Home', 'url' => route('home')],
            ['title' => 'Events (list)', 'url' => route('events')],
            ['title' => 'Galleries (list)', 'url' => route('gallery.type')],
            ['title' => 'Teams (list)', 'url' => route('team.type')],
            ['title' => 'Downloads', 'url' => route('downloads')],
            ['title' => 'Contact', 'url' => route('contact')],
        ];
        $staticPages = array_values(array_filter($staticPages, fn ($i) => $q === '' || str_contains(strtolower($i['title']), strtolower($q))));
        if ($staticPages) {
            $groups[] = ['label' => 'Site Pages', 'items' => collect($staticPages)];
        }

        return response()->json(['groups' => $groups]);
    }
}
