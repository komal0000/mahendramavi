<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Faq;
use App\Models\GalleryType;
use App\Models\Page;
use App\Models\Team;
use App\Models\TeamType;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TinyMceLinkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_internal_links_endpoint_groups_and_search(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'link-admin@admin.com'],
            ['name' => 'Link Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );
        $this->actingAs($admin);

        $page = new Page();
        $page->title = 'Zebra Unique Page';
        $page->short_desc = '';
        $page->desc = '';
        $page->image = '';
        $page->type = 'news';
        $page->save();

        $type = new TeamType();
        $type->name = 'Link Team Type';
        $type->parent_id = 0;
        $type->save();

        $member = new Team();
        $member->name = 'Zebra Person';
        $member->image = '';
        $member->team_type_id = $type->id;
        $member->save();

        $event = new Event();
        $event->title = 'Zebra Event';
        $event->short_desc = '';
        $event->desc = '';
        $event->image = '';
        $event->start = '2026-12-20';
        $event->end = '2026-12-20';
        $event->start_time = '10:00';
        $event->end_time = '12:00';
        $event->addr = 'Hall';
        $event->save();

        $gallery = new GalleryType();
        $gallery->name = 'Zebra Gallery';
        $gallery->icon = '';
        $gallery->save();

        $faq = new Faq();
        $faq->q = 'Zebra question?';
        $faq->a = 'Answer';
        $faq->save();

        $res = $this->getJson(route('admin.tinymce.links'))
            ->assertOk()
            ->assertJsonPath('groups.0.label', 'Pages');

        $flat = collect($res->json('groups'))->flatMap(fn ($g) => collect($g['items'])->map(fn ($i) => $i['url']))->all();
        $this->assertContains(route('page', $page->id), $flat);
        $this->assertContains(route('team.single', $member->id), $flat);
        $this->assertContains(route('event', $event->id), $flat);
        $this->assertContains(route('gallery', $gallery->id), $flat);
        $this->assertContains(route('faq', $faq->id), $flat);
        $this->assertContains(route('home'), $flat);

        // Search narrows to matches
        $search = $this->getJson(route('admin.tinymce.links', ['q' => 'Zebra Unique']))->assertOk();
        $titles = collect($search->json('groups'))->flatMap(fn ($g) => collect($g['items'])->pluck('title'))->all();
        $this->assertContains('Zebra Unique Page', $titles);
        $this->assertNotContains('Zebra Person', $titles);
    }

    public function test_links_endpoint_requires_login(): void
    {
        $this->get(route('admin.tinymce.links'))->assertRedirect(url('/login'));
    }
}
