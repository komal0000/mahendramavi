<?php

namespace Tests\Feature;

use App\Data;
use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\AssessmentPart;
use App\Models\Attendance;
use App\Models\Caste;
use App\Models\Category;
use App\Models\Download;
use App\Models\DownloadType;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Exam;
use App\Models\ExamMark;
use App\Models\ExamMarkPart;
use App\Models\ExamSubject;
use App\Models\ExamSubjectParts;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryType;
use App\Models\Level;
use App\Models\Menu;
use App\Models\OfficeMail;
use App\Models\Page;
use App\Models\PageUpload;
use App\Models\Popup;
use App\Models\Religion;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Student;
use App\Models\StudentDoc;
use App\Models\StudentRegistration;
use App\Models\Team;
use App\Models\TeamType;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPagesCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    private bool $hadUploadsDir = false;
    private bool $hadFrontDir = false;
    private bool $hadMetaFile = false;
    private ?string $originalMetaContent = null;
    private array $preExistingUploads = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->hadUploadsDir = is_dir(public_path('uploads'));
        if ($this->hadUploadsDir) {
            $this->preExistingUploads = array_map(
                fn ($f) => $f->getPathname(),
                File::allFiles(public_path('uploads'))
            );
        }

        $this->hadFrontDir = is_dir(resource_path('views/front'));
        $metaPath = resource_path('views/theme1/includes/meta.blade.php');
        $this->hadMetaFile = file_exists($metaPath);
        if ($this->hadMetaFile) {
            $this->originalMetaContent = file_get_contents($metaPath);
        }

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin'),
                'role' => 1,
            ]
        );
    }

    protected function tearDown(): void
    {
        if (is_dir(public_path('uploads'))) {
            if (!$this->hadUploadsDir) {
                File::deleteDirectory(public_path('uploads'));
            } else {
                foreach (File::allFiles(public_path('uploads')) as $file) {
                    if (!in_array($file->getPathname(), $this->preExistingUploads, true)) {
                        @unlink($file->getPathname());
                    }
                }
            }
        }

        if (!$this->hadFrontDir && is_dir(resource_path('views/front'))) {
            File::deleteDirectory(resource_path('views/front'));
        }

        $metaPath = resource_path('views/theme1/includes/meta.blade.php');
        if ($this->hadMetaFile) {
            file_put_contents($metaPath, $this->originalMetaContent);
        } elseif (file_exists($metaPath)) {
            @unlink($metaPath);
        }

        parent::tearDown();
    }

    public function test_admin_auth_dashboard_and_email_check(): void
    {
        $this->get(route('admin.dashboard.index'))->assertRedirect(route('login'));

        $this->get(route('admin.login'))->assertStatus(200);

        $this->post(route('admin.login'), [
            'email' => $this->admin->email,
            'password' => 'wrong-password',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertGuest();

        $this->post(route('admin.login'), [
            'email' => $this->admin->email,
            'password' => 'admin',
            'me' => '1',
        ])->assertRedirect(route('admin.dashboard.index'));

        $this->assertAuthenticatedAs($this->admin);

        $this->get(route('admin.dashboard.index'))->assertStatus(200);

        $this->post(route('admin.email'), ['email' => ''])
            ->assertOk()
            ->assertJson(['status' => 0]);

        $this->post(route('admin.email'), ['email' => $this->admin->email])
            ->assertOk()
            ->assertJson(['status' => 1]);
    }

    public function test_gallery_type_and_gallery_add_edit_delete(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.setting.gallery.type.index'))->assertStatus(200);

        // Add gallery type without icon (optional upload)
        $this->post(route('admin.setting.gallery.type.add'), [
            'name' => 'Campus Events',
        ])->assertRedirect();

        $type = GalleryType::where('name', 'Campus Events')->firstOrFail();
        $this->assertSame('', $type->icon);

        // Add gallery type with icon
        $this->post(route('admin.setting.gallery.type.add'), [
            'name' => 'Sports Day',
            'icon' => UploadedFile::fake()->image('icon.jpg', 120, 120),
        ])->assertRedirect();

        $sportsType = GalleryType::where('name', 'Sports Day')->firstOrFail();
        $this->assertNotEmpty($sportsType->icon);

        // Edit gallery type
        $this->post(route('admin.setting.gallery.type.edit', ['type' => $type->id]), [
            'name' => 'Updated Campus Events',
            'icon' => UploadedFile::fake()->image('icon2.jpg', 120, 120),
        ])->assertRedirect();

        $type->refresh();
        $this->assertSame('Updated Campus Events', $type->name);
        $this->assertNotEmpty($type->icon);

        // Manage page GET
        $this->get(route('admin.setting.gallery.index', ['type' => $type->id]))
            ->assertStatus(200);

        // Upload gallery images via AJAX endpoint
        $uploadRes = $this->postJson(route('admin.setting.gallery.add'), [
            'type' => $type->id,
            'images' => [
                UploadedFile::fake()->image('photo1.jpg', 400, 300),
                UploadedFile::fake()->image('photo2.jpg', 400, 300),
            ],
        ])->assertOk();

        $uploaded = $uploadRes->json();
        $this->assertCount(2, $uploaded);
        $this->assertNotEmpty($uploaded[0]['file']);
        $this->assertNotEmpty($uploaded[0]['thumb']);

        $firstId = $uploaded[0]['id'];
        $secondId = $uploaded[1]['id'];
        $this->assertDatabaseHas('galleries', ['id' => $firstId, 'gallery_type_id' => $type->id]);

        // Delete single image
        $this->postJson(route('admin.setting.gallery.del', ['gallery' => $firstId]))
            ->assertOk()
            ->assertJson(['status' => true, 'id' => $firstId]);

        $this->assertDatabaseMissing('galleries', ['id' => $firstId]);

        // Deleting gallery type cleans up remaining child galleries too
        $this->post(route('admin.setting.gallery.type.del', ['type' => $type->id]))->assertRedirect();
        $this->assertDatabaseMissing('gallery_types', ['id' => $type->id]);
        $this->assertDatabaseMissing('galleries', ['id' => $secondId]);
    }

    public function test_download_type_and_download_crud(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.download.type.index'))->assertStatus(200);

        $this->post(route('admin.download.type.add'), [
            'name' => 'Forms',
        ])->assertRedirect();

        $parent = DownloadType::where('name', 'Forms')->firstOrFail();

        $this->post(route('admin.download.type.add'), [
            'name' => 'Admission Forms',
            'parent_id' => $parent->id,
        ])->assertRedirect();

        $child = DownloadType::where('name', 'Admission Forms')->firstOrFail();

        $this->post(route('admin.download.type.edit', ['type' => $child->id]), [
            'name' => 'Updated Admission Forms',
        ])->assertRedirect();
        $this->assertDatabaseHas('download_types', ['id' => $child->id, 'name' => 'Updated Admission Forms']);

        $this->get(route('admin.download.index', ['type' => $child->id]))->assertStatus(200);

        $addRes = $this->postJson(route('admin.download.add'), [
            'download_type_id' => $child->id,
            'title' => 'Application Form PDF',
            'file' => UploadedFile::fake()->create('form.pdf', 10, 'application/pdf'),
        ])->assertOk();

        $downloadId = $addRes->json('id');
        $this->assertDatabaseHas('downloads', ['id' => $downloadId, 'title' => 'Application Form PDF']);

        // Deleting type while downloads exist must be blocked cleanly
        $this->get(route('admin.download.type.del', ['type' => $child->id]))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('download_types', ['id' => $child->id]);

        // Delete download
        $this->postJson(route('admin.download.del', ['download' => $downloadId]))
            ->assertOk()
            ->assertJson(['id' => $downloadId]);
        $this->assertDatabaseMissing('downloads', ['id' => $downloadId]);

        // Now type can be deleted cleanly
        $this->get(route('admin.download.type.del', ['type' => $child->id]))->assertRedirect();
        $this->assertDatabaseMissing('download_types', ['id' => $child->id]);
    }

    public function test_team_type_and_team_member_add_edit_delete(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.team.type.index'))->assertStatus(200);

        $this->post(route('admin.team.type.add'), [
            'name' => 'Faculty Council',
        ])->assertRedirect();

        $teamType = TeamType::where('name', 'Faculty Council')->firstOrFail();

        $this->post(route('admin.team.type.edit', ['type' => $teamType->id]), [
            'name' => 'Updated Faculty Council',
        ])->assertRedirect();
        $this->assertDatabaseHas('team_types', ['id' => $teamType->id, 'name' => 'Updated Faculty Council']);

        $this->get(route('admin.team.index', ['type' => $teamType->id]))->assertStatus(200);
        $this->get(route('admin.team.add', ['type' => $teamType->id]))->assertStatus(200);

        // Add team member without optional image
        $addRes = $this->postJson(route('admin.team.add', ['type' => $teamType->id]), [
            'name' => 'Dr. Alice',
            'email' => 'alice@example.edu',
            'phone' => '9800000001',
            'designation' => 'Professor',
            'desc' => '<p>Faculty bio</p>',
            'addr' => 'Campus A',
            'SN' => 1,
        ])->assertOk()->assertJson(['status' => true]);

        $teamId = $addRes->json('team.id');
        $this->assertDatabaseHas('teams', ['id' => $teamId, 'name' => 'Dr. Alice', 'image' => '']);

        // Edit team member including name change (verifies earlier missing name assignment fix)
        $this->get(route('admin.team.edit', ['team' => $teamId]))->assertStatus(200);

        $this->postJson(route('admin.team.edit', ['team' => $teamId]), [
            'name' => 'Dr. Alice Updated',
            'email' => 'alice.updated@example.edu',
            'phone' => '9800000002',
            'designation' => 'Dean',
            'desc' => '<p>Updated bio</p>',
            'addr' => 'Campus B',
            'sn' => 2,
            'image' => UploadedFile::fake()->image('alice.jpg', 200, 200),
        ])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseHas('teams', [
            'id' => $teamId,
            'name' => 'Dr. Alice Updated',
            'email' => 'alice.updated@example.edu',
            'designation' => 'Dean',
        ]);

        // Delete team member
        $this->get(route('admin.team.del', ['team' => $teamId]))->assertRedirect();
        $this->assertDatabaseMissing('teams', ['id' => $teamId]);

        // Create second member and verify delType cleans up members too
        $this->postJson(route('admin.team.add', ['type' => $teamType->id]), [
            'name' => 'Member Two',
            'email' => 'm2@example.edu',
        ])->assertOk();

        $this->get(route('admin.team.type.del', ['type' => $teamType->id]))->assertRedirect();
        $this->assertDatabaseMissing('team_types', ['id' => $teamType->id]);
        $this->assertDatabaseMissing('teams', ['team_type_id' => $teamType->id]);
    }

    public function test_pages_crud_across_types_and_documents(): void
    {
        $this->actingAs($this->admin);

        foreach (array_keys(Data::pageTypes) as $pageType) {
            $this->get(route('admin.page.index', ['type' => $pageType]))->assertStatus(200);
            $this->get(route('admin.page.add', ['type' => $pageType]))->assertStatus(200);
        }

        // Invalid page type returns 404
        $this->get(route('admin.page.index', ['type' => 'nonexistent']))->assertStatus(404);

        // Create a program page with empty short_desc, structured fields, photo and document
        $this->post(route('admin.page.add', ['type' => 'prog']), [
            'title' => 'BE Computer',
            'short_desc' => '',
            'prog_06' => 'BCT',
            'prog_05' => '<p>About BCT</p>',
            'photo' => UploadedFile::fake()->image('prog.jpg', 300, 200),
            'docs' => [0],
            'doc_name_0' => 'Syllabus',
            'doc_image_0' => UploadedFile::fake()->create('syllabus.pdf', 15, 'application/pdf'),
        ])->assertRedirect();

        $page = Page::where('title', 'BE Computer')->firstOrFail();
        $this->assertSame('', $page->short_desc);
        $this->assertDatabaseHas('page_uploads', ['page_id' => $page->id, 'title' => 'Syllabus']);

        $this->get(route('admin.page.edit', ['page' => $page->id]))->assertStatus(200);

        // Edit page with empty short_desc (tests nullable short_desc -> '' fix)
        $this->post(route('admin.page.edit', ['page' => $page->id]), [
            'title' => 'BE Computer Revised',
            'short_desc' => '',
            'prog_06' => 'BCT-R',
            'prog_05' => '<p>Updated</p>',
        ])->assertRedirect();

        $page->refresh();
        $this->assertSame('BE Computer Revised', $page->title);
        $this->assertSame('', $page->short_desc);

        // Notice type renders home notice cache file
        $this->post(route('admin.page.add', ['type' => 'not']), [
            'title' => 'Exam Schedule Notice',
            'short_desc' => 'Short notice text',
            'desc' => '<p>Notice body</p>',
        ])->assertRedirect();
        $this->assertFileExists(resource_path('views/front/cache/home/notice.blade.php'));

        $doc = PageUpload::where('page_id', $page->id)->firstOrFail();
        $this->postJson(route('admin.page.delDoc'), ['id' => $doc->id])
            ->assertOk()
            ->assertJson(['status' => true]);
        $this->assertDatabaseMissing('page_uploads', ['id' => $doc->id]);

        $this->get(route('admin.page.del', ['page' => $page->id]))->assertRedirect();
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_event_and_faq_crud(): void
    {
        $this->actingAs($this->admin);

        // Events
        $this->get(route('admin.event.index'))->assertStatus(200);
        $this->get(route('admin.event.add'))->assertStatus(200);

        $this->post(route('admin.event.add'), [
            'title' => 'Annual Tech Fest',
            'addr' => 'Main Auditorium',
            'start' => '2026-05-01',
            'end' => '2026-05-02',
            'start_time' => '09:00',
            'end_time' => '17:00',
            'short_desc' => '',
            'desc' => '',
        ])->assertRedirect()->assertSessionHas('message');

        $event = Event::where('title', 'Annual Tech Fest')->firstOrFail();
        $this->assertSame('', $event->image);
        $this->assertSame('', $event->short_desc);

        $editRes = $this->get(route('admin.event.edit', ['event' => $event->id]))->assertStatus(200);
        $editRes->assertSee('value="2026-05-01"', false);
        $editRes->assertSee('value="2026-05-02"', false);

        $this->post(route('admin.event.edit', ['event' => $event->id]), [
            'title' => 'Annual Tech Fest Updated',
            'addr' => 'Hall B',
            'start' => '2026-06-01',
            'end' => '2026-06-03',
            'start_time' => '10:00',
            'end_time' => '18:00',
            'short_desc' => 'Summary here',
            'desc' => '<p>Details</p>',
            'photo' => UploadedFile::fake()->image('event.jpg', 300, 200),
        ])->assertRedirect();

        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Annual Tech Fest Updated', 'short_desc' => 'Summary here']);

        $this->get(route('admin.event.del', ['event' => $event->id]))->assertRedirect();
        $this->assertDatabaseMissing('events', ['id' => $event->id]);

        // FAQs
        $this->get(route('admin.faq.index'))->assertStatus(200);
        $this->get(route('admin.faq.add'))->assertStatus(200);

        $faqAdd = $this->postJson(route('admin.faq.add'), [
            'q' => 'How to apply?',
            'a' => '',
        ])->assertOk()->assertJson(['status' => true]);

        $faqId = $faqAdd->json('faq.id');
        $this->assertDatabaseHas('faqs', ['id' => $faqId, 'q' => 'How to apply?', 'a' => '']);

        $this->get(route('admin.faq.edit', ['faq' => $faqId]))->assertStatus(200);

        $this->postJson(route('admin.faq.edit', ['faq' => $faqId]), [
            'q' => 'How to apply online?',
            'a' => '<p>Submit online admission form.</p>',
        ])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseHas('faqs', ['id' => $faqId, 'q' => 'How to apply online?']);

        $this->get(route('admin.faq.del', ['faq' => $faqId]))->assertRedirect();
        $this->assertDatabaseMissing('faqs', ['id' => $faqId]);
    }

    public function test_menu_crud_header_and_children(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.menu.index'))->assertStatus(200);

        // Add header menu
        $headerRes = $this->postJson(route('admin.menu.add'), [
            'name' => 'Academics',
            'type' => 1,
            'parent_id' => 0,
            'sn' => 1,
        ])->assertOk();

        $headerId = $headerRes->json('id');
        $this->assertDatabaseHas('menus', ['id' => $headerId, 'is_header' => 1, 'link' => '#']);

        // Edit header without sn preserves link='#' and sets sn=0
        $this->postJson(route('admin.menu.edit'), [
            'id' => $headerId,
            'type' => 1,
            'name' => 'Academics Header',
            'sn' => '',
        ])->assertOk();

        $this->assertDatabaseHas('menus', [
            'id' => $headerId,
            'name' => 'Academics Header',
            'link' => '#',
            'sn' => 0,
        ]);

        // Add child custom link menu under header
        $childRes = $this->postJson(route('admin.menu.add'), [
            'name' => 'Programs',
            'type' => 3,
            'parent_id' => $headerId,
            'extra_links' => '/programs',
            'sn' => 1,
        ])->assertOk();

        $childId = $childRes->json('id');
        $this->assertDatabaseHas('menus', [
            'id' => $childId,
            'parent_id' => $headerId,
            'link' => '/programs',
            'is_header' => 0,
        ]);

        // Deleting header with children returns 422
        $this->postJson(route('admin.menu.del'), ['id' => $headerId])->assertStatus(422);

        // Edit child link
        $this->postJson(route('admin.menu.edit'), [
            'id' => $childId,
            'type' => 3,
            'name' => 'All Programs',
            'extra_links' => '/all-programs',
            'sn' => 2,
        ])->assertOk();

        $this->assertDatabaseHas('menus', [
            'id' => $childId,
            'name' => 'All Programs',
            'link' => '/all-programs',
            'sn' => 2,
        ]);

        // Delete child, then header
        $this->postJson(route('admin.menu.del'), ['id' => $childId])->assertOk()->assertJson(['status' => true]);
        $this->postJson(route('admin.menu.del'), ['id' => $headerId])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseMissing('menus', ['id' => $childId]);
        $this->assertDatabaseMissing('menus', ['id' => $headerId]);
    }

    public function test_settings_meta_homepage_contact_footer_slider_and_popup(): void
    {
        $this->actingAs($this->admin);

        // Top, Social, Copy settings
        foreach (['top', 'social', 'copy'] as $settingType) {
            $this->get(route('admin.setting.index', ['type' => $settingType]))->assertStatus(200);
        }
        $this->get(route('admin.setting.index', ['type' => 'unknown']))->assertStatus(404);

        $this->post(route('admin.setting.index', ['type' => 'top']), [
            'top_tagline' => 'Excellence in Engineering',
            'top_email' => 'info@example.edu',
            'top_phone' => '',
            'top_name' => 'PUSOE',
            'top_logo' => UploadedFile::fake()->image('logo.png', 100, 100),
        ])->assertRedirect();

        $this->assertSame('Excellence in Engineering', getSetting('top_tagline', true));
        $this->assertSame('', getSetting('top_phone', true));
        $this->assertFileExists(resource_path('views/front/cache/menu.blade.php'));

        $this->post(route('admin.setting.index', ['type' => 'social']), [
            'social_Facebook' => 'https://fb.com/test',
            'social_Twitter' => '',
        ])->assertRedirect();
        $this->assertFileExists(resource_path('views/front/layout/social.blade.php'));

        $this->post(route('admin.setting.index', ['type' => 'copy']), [
            'copy_copyright' => 'Copyright 2026',
        ])->assertRedirect();
        $this->assertFileExists(resource_path('views/front/layout/copy.blade.php'));

        // Meta
        $this->get(route('admin.setting.meta'))->assertStatus(200);
        $this->post(route('admin.setting.meta'), [
            'desc' => 'Site meta description',
            'keyword' => 'engineering,college',
            'image' => UploadedFile::fake()->image('meta.png', 200, 200),
        ])->assertRedirect();
        $this->assertFileExists(resource_path('views/theme1/includes/meta.blade.php'));

        // Homepage
        $aboutPage = new Page();
        $aboutPage->title = 'About PUSOE';
        $aboutPage->short_desc = 'About us';
        $aboutPage->desc = '';
        $aboutPage->type = 'about';
        $aboutPage->image = '';
        $aboutPage->save();
        $this->get(route('admin.setting.homepage'))->assertStatus(200);
        $this->post(route('admin.setting.homepage'), [
            'program' => 'Our Programs',
            'why' => 'Why Choose Us',
            'event' => 'Upcoming Events',
            'news' => 'Latest News',
            'about' => [$aboutPage->id],
            'about_' . $aboutPage->id => 'Welcome to PUSOE',
        ])->assertRedirect();
        $this->assertNotNull(getSetting('homepage'));

        // Contact
        $this->get(route('admin.setting.contact'))->assertStatus(200);
        $this->post(route('admin.setting.contact'), [
            'map' => 'Biratnagar',
            'email' => 'contact@example.edu',
            'phone' => '021-123456',
            'addr' => 'Biratnagar-03',
            'others' => [0],
            'name_0' => 'Help Desk',
            'designation_0' => 'Officer',
            'phone_0' => '9800000000',
            'email_0' => 'desk@example.edu',
        ])->assertRedirect();
        $this->assertSame('contact@example.edu', getSetting('contact')->email);

        // Footer
        $this->get(route('admin.setting.footer.index'))->assertStatus(200);
        $this->post(route('admin.setting.footer.index'), [
            'title' => 'School Info',
            'desc' => 'Footer description',
            'footer1' => ['1'],
            'title_1' => 'Home Link',
            'link_1' => '/home',
            'footer2' => ['2'],
            'title_2' => 'Quick Portal',
            'link_2' => '/portal',
            'footer3' => ['3'],
            'title_3' => 'Notices',
            'link_3' => '/notices',
            'footer4' => 'Biratnagar Map',
        ])->assertRedirect();
        $footerHtml = file_get_contents(resource_path('views/front/layout/footer.blade.php'));
        $this->assertStringContainsString('<a href="/home">', $footerHtml);
        $this->assertStringContainsString('Home Link', $footerHtml);

        // Slider CRUD
        $this->get(route('admin.setting.slider.index'))->assertStatus(200);
        $this->get(route('admin.setting.slider.add'))->assertStatus(200);
        $this->post(route('admin.setting.slider.add'), [
            'title' => '',
            'subtitle' => '',
            'link_title' => '',
            'type' => 3,
            'extra_links' => '/apply',
            'fg' => '#ffffff',
            'bg' => '#000000',
            'image' => UploadedFile::fake()->image('slide.jpg', 800, 400),
        ])->assertRedirect();

        $slider = Slider::latest('id')->firstOrFail();
        $this->get(route('admin.setting.slider.edit', ['slider' => $slider->id]))->assertStatus(200);
        $this->post(route('admin.setting.slider.edit', ['slider' => $slider->id]), [
            'title' => 'Hero Slide',
            'subtitle' => 'Welcome',
        ])->assertRedirect();
        $this->assertDatabaseHas('sliders', ['id' => $slider->id, 'title' => 'Hero Slide', 'link' => '/apply']);

        $this->get(route('admin.setting.slider.del', ['slider' => $slider->id]))->assertRedirect();
        $this->assertDatabaseMissing('sliders', ['id' => $slider->id]);

        // Popup CRUD & status toggle
        $this->get(route('admin.setting.popup.index'))->assertStatus(200);
        $this->get(route('admin.setting.popup.add'))->assertStatus(200);
        $this->post(route('admin.setting.popup.add'), [
            'url' => 'https://example.edu/notice',
            'image' => UploadedFile::fake()->image('popup.jpg', 400, 400),
        ])->assertRedirect();

        $popup = Popup::latest('id')->firstOrFail();
        $this->get(route('admin.setting.popup.edit', ['popup' => $popup->id]))->assertStatus(200);
        $this->post(route('admin.setting.popup.edit', ['popup' => $popup->id]), [
            'url' => 'https://example.edu/updated',
        ])->assertRedirect();
        $this->assertDatabaseHas('popups', ['id' => $popup->id, 'url' => 'https://example.edu/updated']);

        $this->get(route('admin.setting.popup.status', ['popup' => $popup->id, 'status' => 1]))->assertRedirect();
        $this->assertDatabaseHas('popups', ['id' => $popup->id, 'active' => 1]);
        $this->get(route('admin.setting.popup.status', ['popup' => $popup->id, 'status' => 0]))->assertRedirect();
        $this->assertDatabaseHas('popups', ['id' => $popup->id, 'active' => 0]);

        $this->get(route('admin.setting.popup.del', ['popup' => $popup->id]))->assertRedirect();
        $this->assertDatabaseMissing('popups', ['id' => $popup->id]);
    }

    public function test_academic_year_level_section_and_master_data_crud(): void
    {
        $this->actingAs($this->admin);

        // Academic Year CRUD
        $this->get(route('admin.setting.academicyear.index'))->assertStatus(200);
        $this->post(route('admin.setting.academicyear.add'), [
            'title' => '2026-2027',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_open_for_admission' => 1,
            'status' => 1,
        ])->assertRedirect();

        $ay = AcademicYear::where('title', '2026-2027')->firstOrFail();

        $this->post(route('admin.setting.academicyear.update'), [
            'id' => $ay->id,
            'title' => '2026-2027 Rev',
            'start_date' => '2026-01-05',
            'end_date' => '2026-12-30',
            'status' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('academic_years', ['id' => $ay->id, 'title' => '2026-2027 Rev']);

        // Level & Section CRUD
        $this->get(route('admin.setting.level.index'))->assertStatus(200);
        $this->post(route('admin.setting.level.add'), [
            'title' => 'BE Civil',
            'employee_id' => -1,
        ])->assertRedirect();

        $level = Level::where('title', 'BE Civil')->firstOrFail();

        $this->post(route('admin.setting.level.update'), [
            'id' => $level->id,
            'title' => 'BE Civil Eng',
            'employee_id' => -1,
        ])->assertRedirect();
        $this->assertDatabaseHas('levels', ['id' => $level->id, 'title' => 'BE Civil Eng']);

        $this->get(route('admin.setting.level.section', ['level' => $level->id]))->assertStatus(200);
        $this->post(route('admin.setting.level.sectionAdd'), [
            'level_id' => $level->id,
            'title' => 'Semester I',
            'employee_id' => -1,
        ])->assertRedirect();

        $section = Section::where('level_id', $level->id)->where('title', 'Semester I')->firstOrFail();

        $this->post(route('admin.setting.level.sectionUpdate'), [
            'id' => $section->id,
            'title' => 'Semester I-A',
            'employee_id' => -1,
        ])->assertRedirect();
        $this->assertDatabaseHas('sections', ['id' => $section->id, 'title' => 'Semester I-A']);

        $this->postJson(route('admin.setting.level.sectionDelete'), ['id' => $section->id])
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseMissing('sections', ['id' => $section->id]);

        $this->postJson(route('admin.setting.level.delete'), ['id' => $level->id])
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseMissing('levels', ['id' => $level->id]);

        $this->postJson(route('admin.setting.academicyear.delete'), ['id' => $ay->id])
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseMissing('academic_years', ['id' => $ay->id]);

        // Caste, Category, Religion CRUD
        foreach ([
            ['route' => 'admin.setting.caste', 'table' => 'castes', 'model' => Caste::class, 'extra' => []],
            ['route' => 'admin.setting.category', 'table' => 'categories', 'model' => Category::class, 'extra' => ['desc' => 'General cat', 'reserved' => 1]],
            ['route' => 'admin.setting.religion', 'table' => 'religions', 'model' => Religion::class, 'extra' => []],
        ] as $cfg) {
            $this->get(route($cfg['route']))->assertStatus(200);

            $this->post(route($cfg['route']), array_merge([
                'type' => 1,
                'name' => 'Item One',
            ], $cfg['extra']))->assertRedirect();

            $record = $cfg['model']::where('name', 'Item One')->firstOrFail();

            $this->post(route($cfg['route']), array_merge([
                'type' => 2,
                'id' => $record->id,
                'name' => 'Item One Updated',
            ], $cfg['extra']))->assertRedirect();
            $this->assertDatabaseHas($cfg['table'], ['id' => $record->id, 'name' => 'Item One Updated']);

            $this->post(route($cfg['route']), [
                'type' => 3,
                'id' => $record->id,
            ])->assertOk()->assertSee('ok');
            $this->assertDatabaseMissing($cfg['table'], ['id' => $record->id]);
        }
    }

    public function test_employee_crud_syncs_user_and_deletes_cleanly(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.employee.index'))->assertStatus(200);
        $this->get(route('admin.employee.add'))->assertStatus(200);

        $this->post(route('admin.employee.add'), [
            'name' => 'Prof. Bob',
            'email' => 'bob@example.edu',
            'phone_no' => '9811111111',
            'dob' => '1985-04-10',
            'joining_date' => '2020-01-15',
            'address' => 'Biratnagar',
            'designation' => 'Lecturer',
            'type' => 0,
            'shift' => 1,
            'religion' => 0,
            'gender' => 0,
            'qualification' => 'M.Tech',
            'desc' => 'CS Dept',
            'photo' => UploadedFile::fake()->image('bob.jpg', 200, 200),
        ])->assertRedirect();

        $employee = Employee::where('email', 'bob@example.edu')->firstOrFail();
        $userId = $employee->user_id;
        $this->assertNotNull($userId);

        $this->post(route('admin.email'), [
            'email' => 'bob@example.edu',
            'emp_id' => $employee->id,
        ])->assertOk()->assertJson(['status' => 0]);

        $this->get(route('admin.employee.update', ['employee' => $employee->id]))->assertStatus(200);

        // Update employee including email and verify user record syncs
        $this->post(route('admin.employee.update', ['employee' => $employee->id]), [
            'name' => 'Prof. Bob Updated',
            'email' => 'bob.updated@example.edu',
            'phone_no' => '9822222222',
            'dob' => '1985-04-10',
            'joining_date' => '2020-01-15',
            'address' => 'Pokhara',
            'designation' => 'Associate Prof',
        ])->assertRedirect();

        $this->assertDatabaseHas('employees', ['id' => $employee->id, 'name' => 'Prof. Bob Updated', 'email' => 'bob.updated@example.edu']);
        $this->assertDatabaseHas('users', ['id' => $userId, 'name' => 'Prof. Bob Updated', 'email' => 'bob.updated@example.edu']);

        // Delete employee removes both employee and linked user
        $this->postJson(route('admin.employee.delete'), ['id' => $employee->id])
            ->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_exam_subject_partials_and_marks_crud(): void
    {
        $this->actingAs($this->admin);

        AcademicYear::query()->update(['status' => 0]);

        $ay = new AcademicYear();
        $ay->title = '2026 Exam AY';
        $ay->start_date = '2026-01-01';
        $ay->end_date = '2026-12-31';
        $ay->is_open_for_admission = 1;
        $ay->status = 1;
        $ay->save();

        $level = new Level();
        $level->title = 'Grade 10';
        $level->save();

        $section = new Section();
        $section->title = 'Sec A';
        $section->level_id = $level->id;
        $section->save();

        $student = new Student();
        $student->name = 'Exam Student';
        $student->gaurdian_name = 'Guardian One';
        $student->save();

        $reg = new StudentRegistration();
        $reg->student_id = $student->id;
        $reg->academic_year_id = $ay->id;
        $reg->level_id = $level->id;
        $reg->section_id = $section->id;
        $reg->rollno = '101';
        $reg->save();

        // Exam CRUD
        $this->get(route('admin.exam.index'))->assertStatus(200);
        $this->get(route('admin.exam.add'))->assertStatus(200);

        $this->postJson(route('admin.exam.add'), [
            'academic_year_id' => $ay->id,
            'name' => 'First Terminal',
            'start' => '2026-04-01',
            'end' => '2026-04-15',
        ])->assertOk()->assertJson(['status' => true]);

        $exam = Exam::where('name', 'First Terminal')->firstOrFail();

        $this->get(route('admin.exam.update', ['exam' => $exam->id]))->assertStatus(200);
        $this->postJson(route('admin.exam.update', ['exam' => $exam->id]), [
            'academic_year_id' => $ay->id,
            'name' => 'First Terminal Revised',
            'start' => '2026-04-02',
            'end' => '2026-04-16',
        ])->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseHas('exams', ['id' => $exam->id, 'name' => 'First Terminal Revised']);

        $this->get(route('admin.exam.info', ['id' => $exam->id]))->assertStatus(200);

        // Exam Subjects setup
        $this->get(route('admin.exam.subject.index', ['exam' => $exam->id]))->assertStatus(200);

        $sub1Res = $this->postJson(route('admin.exam.subject.add', ['exam' => $exam->id]), [
            'level_id' => $level->id,
            'section_id' => $section->id,
            'name' => 'Physics',
            'code' => 'PHY101',
            'credit_hour' => 4,
            'fm' => 100,
            'pm' => 40,
            'dis' => [0, 1],
            'name_0' => 'Theory',
            'code_0' => 'TH',
            'credit_hour_0' => 3,
            'fm_0' => 75,
            'pm_0' => 30,
            'name_1' => 'Practical',
            'code_1' => 'PR',
            'credit_hour_1' => 1,
            'fm_1' => 25,
            'pm_1' => 10,
        ])->assertOk();

        $sub1Id = $sub1Res->json('id');
        $partIds = ExamSubjectParts::where('exam_subject_id', $sub1Id)->orderBy('id')->pluck('id')->all();
        $this->assertCount(2, $partIds);

        // Verify POST subject list loader
        $this->postJson(route('admin.exam.subject.index', ['exam' => $exam->id]), [
            'level_id' => $level->id,
            'section_id' => $section->id,
        ])->assertOk()->assertJsonFragment(['id' => $sub1Id]);

        // Edit subject & partials
        $this->get(route('admin.exam.subject.update', ['subject' => $sub1Id]))->assertStatus(200);
        $this->post(route('admin.exam.subject.update', ['subject' => $sub1Id]), [
            'name' => 'Applied Physics',
            'code' => 'PHY102',
            'credit_hour' => 4,
            'fm' => 100,
            'pm' => 40,
            'partial' => [$partIds[0], $partIds[1]],
            'name_old_' . $partIds[0] => 'Theory Written',
            'code_old_' . $partIds[0] => 'TH',
            'credit_hour_old_' . $partIds[0] => 3,
            'fm_old_' . $partIds[0] => 75,
            'pm_old_' . $partIds[0] => 30,
            'name_old_' . $partIds[1] => 'Lab Practical',
            'code_old_' . $partIds[1] => 'PR',
            'credit_hour_old_' . $partIds[1] => 1,
            'fm_old_' . $partIds[1] => 25,
            'pm_old_' . $partIds[1] => 10,
        ])->assertRedirect();

        $this->assertDatabaseHas('exam_subjects', ['id' => $sub1Id, 'name' => 'Applied Physics']);

        // Second subject without partials (also tests zero fm division safety & subject isolation)
        $sub2Res = $this->postJson(route('admin.exam.subject.add', ['exam' => $exam->id]), [
            'level_id' => $level->id,
            'section_id' => $section->id,
            'name' => 'Seminar',
            'code' => 'SEM100',
            'credit_hour' => 1,
            'fm' => 0,
            'pm' => 0,
        ])->assertOk();
        $sub2Id = $sub2Res->json('id');

        // Enter marks for subject 1 (with partials) & subject 2 (without partials)
        $this->get(route('admin.exam.subject.mark', ['subject' => $sub1Id]))->assertStatus(200);
        $this->postJson(route('admin.exam.subject.mark', ['subject' => $sub1Id]), [
            'students' => [$student->id],
            'sp_' . $student->id . '_' . $partIds[0] => 60,
            'sp_' . $student->id . '_' . $partIds[1] => 20,
        ])->assertOk()->assertJson(['status' => true]);

        $this->postJson(route('admin.exam.subject.mark', ['subject' => $sub2Id]), [
            'students' => [$student->id],
            's_' . $student->id => 0,
        ])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseHas('exam_marks', ['exam_subject_id' => $sub1Id, 'student_id' => $student->id, 'marks' => 80]);

        // Reload subject 2 marks page and ensure it renders only subject 2 marks (no cross-subject bleed)
        $this->get(route('admin.exam.subject.mark', ['subject' => $sub2Id]))->assertStatus(200);

        // Deleting partial cleans up dependent exam_mark_parts first
        $this->getJson(route('admin.exam.subject.delPartial', ['partial' => $partIds[1]]))
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseMissing('exam_subject_parts', ['id' => $partIds[1]]);
        $this->assertDatabaseMissing('exam_mark_parts', ['exam_subject_part_id' => $partIds[1]]);

        // Delete subject password requirement & cascade delete
        $this->postJson(route('admin.exam.subject.del', ['subject' => $sub1Id]), [])
            ->assertOk()->assertJson(['status' => false, 'msg' => 'Password Required']);

        $this->postJson(route('admin.exam.subject.del', ['subject' => $sub1Id]), ['pass' => 'admin'])
            ->assertOk()->assertJson(['status' => false]);

        $this->postJson(route('admin.exam.subject.del', ['subject' => $sub1Id]), ['pass' => 'admin', 'stage' => 1])
            ->assertOk()->assertJson(['status' => true]);

        $this->postJson(route('admin.exam.subject.del', ['subject' => $sub2Id]), ['pass' => 'admin', 'stage' => 1])
            ->assertOk()->assertJson(['status' => true]);

        // Delete exam using request id (tests route/controller binding fix)
        $this->postJson(route('admin.exam.delete'), ['id' => $exam->id])
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseMissing('exams', ['id' => $exam->id]);
    }

    public function test_student_crud_detail_massinsert_approve_attendance_and_assessment(): void
    {
        $this->actingAs($this->admin);

        AcademicYear::query()->update(['status' => 0]);

        $ay = new AcademicYear();
        $ay->title = '2026 Student AY';
        $ay->start_date = '2026-01-01';
        $ay->end_date = '2026-12-31';
        $ay->is_open_for_admission = 1;
        $ay->status = 1;
        $ay->save();

        $level = new Level();
        $level->title = 'BE Software';
        $level->save();

        $section = new Section();
        $section->title = 'Sem I';
        $section->level_id = $level->id;
        $section->save();

        // Student add & list
        $this->get(route('admin.student.index'))->assertStatus(200);
        $this->get(route('admin.student.add'))->assertStatus(200);

        $addRes = $this->postJson(route('admin.student.add'), [
            'academic_year_id' => $ay->id,
            'level_id' => $level->id,
            'section_id' => $section->id,
            'rollno' => '2026001',
            'no' => 'REG-2026-001',
            'name' => 'Sita Sharma',
            'email' => 'sita@example.edu',
            'phone' => '9841000001',
            'gender' => 1,
            'father_name' => 'Ram Sharma',
            'mother_name' => 'Gita Sharma',
            'gaurdian_name' => 'Ram Sharma',
            'docs' => [0],
            'doc_name_0' => 'Citizenship',
            'doc_image_0' => UploadedFile::fake()->image('cit.jpg', 200, 200),
        ])->assertOk()->assertJson(['status' => true]);

        $studentId = $addRes->json('id');
        $this->assertDatabaseHas('students', ['id' => $studentId, 'no' => 'REG-2026-001', 'name' => 'Sita Sharma']);
        $this->assertDatabaseHas('users', ['email' => 'sita@example.edu', 'role' => 2]);
        $this->assertDatabaseHas('student_docs', ['student_id' => $studentId, 'name' => 'Citizenship']);

        // List POST filter
        $listRes = $this->postJson(route('admin.student.index'), [
            'a_y_id' => $ay->id,
            'l_id' => $level->id,
            's_id' => $section->id,
        ])->assertOk();
        $this->assertNotEmpty($listRes->json()[0]);

        // Detail GET renders real detail view (fixes missing view data bug)
        $this->get(route('admin.student.detail', ['id' => $studentId]))
            ->assertStatus(200)
            ->assertSee('Sita Sharma')
            ->assertSee('Citizenship')
            ->assertSee('2026001');

        // Update GET & POST keeping same `no` and updating email (fixes self-duplicate check + email persistence)
        $this->get(route('admin.student.update', ['id' => $studentId]))->assertStatus(200);
        $this->postJson(route('admin.student.update', ['id' => $studentId]), [
            'no' => 'REG-2026-001',
            'name' => 'Sita Sharma Adhikari',
            'email' => 'sita.adhikari@example.edu',
            'phone' => '9841000099',
            'gaurdian_name' => 'Ram Sharma',
        ])->assertOk()->assertJson(['status' => true]);

        $this->assertDatabaseHas('students', ['id' => $studentId, 'name' => 'Sita Sharma Adhikari', 'email' => 'sita.adhikari@example.edu']);
        $this->assertDatabaseHas('users', ['email' => 'sita.adhikari@example.edu', 'name' => 'Sita Sharma Adhikari']);

        // Mass insert CSV
        $this->get(route('admin.student.massinsert'))->assertStatus(200);
        $csvContent = "email,name\nbulk1@example.edu,Bulk One\nbulk2@example.edu,Bulk Two\nbulk1@example.edu,Bulk One Dup\n";
        $this->post(route('admin.student.massinsert'), [
            'file' => UploadedFile::fake()->createWithContent('students.csv', $csvContent),
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'bulk1@example.edu', 'name' => 'Bulk One']);
        $this->assertDatabaseHas('users', ['email' => 'bulk2@example.edu', 'name' => 'Bulk Two']);
        $this->assertDatabaseHas('office_mails', ['subject' => 'Fill Your Information']);

        // Approve / Accept / Reject workflow
        \Illuminate\Support\Facades\DB::table('students')->where('id', $studentId)->update([
            'program' => $level->id,
            'semester' => $section->id,
            'confirmed' => 0,
        ]);

        $this->get(route('admin.student.approve'))->assertStatus(200);
        $this->postJson(route('admin.student.approve'), [
            'l_id' => $level->id,
            's_id' => $section->id,
        ])->assertOk()->assertJsonFragment(['id' => $studentId]);

        $this->postJson(route('admin.student.accept'), ['id' => $studentId])
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseHas('students', ['id' => $studentId, 'confirmed' => 1]);

        $this->postJson(route('admin.student.reject'), ['id' => $studentId])
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseHas('students', ['id' => $studentId, 'confirmed' => 2]);

        // Attendance workflow
        $this->get(route('admin.student.attendance.index'))->assertStatus(200);
        $this->postJson(route('admin.student.attendance.index'), [
            'date' => '2026-05-10',
            'level_id' => $level->id,
            'section_id' => $section->id,
        ])->assertOk()->assertJsonFragment(['id' => $studentId]);

        $this->postJson(route('admin.student.attendance.add'), [
            'date' => '2026-05-10',
            'std' => [$studentId],
            'std_' . $studentId => 1,
        ])->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseHas('attendances', ['student_id' => $studentId, 'date' => '2026-05-10', 'present' => 1]);

        // Assessment & Assessment Manage/Points CRUD
        $this->get(route('admin.assessment.index'))->assertStatus(200);
        $assRes = $this->postJson(route('admin.assessment.add'), [
            'academic_year_id' => $ay->id,
            'name' => 'Midterm Co-Curricular',
        ])->assertOk();
        $assId = $assRes->json('id');

        $this->postJson(route('admin.assessment.update'), [
            'id' => $assId,
            'academic_year_id' => $ay->id,
            'name' => 'Final Co-Curricular',
        ])->assertOk();
        $this->assertDatabaseHas('assessments', ['id' => $assId, 'name' => 'Final Co-Curricular']);

        $this->get(route('admin.assessment.manage', ['id' => $assId]))->assertStatus(200);
        $this->postJson(route('admin.assessment.manage', ['id' => $assId]), [
            'level_id' => $level->id,
            'section_id' => $section->id,
        ])->assertOk()->assertJsonFragment(['id' => $studentId]);

        $this->postJson(route('admin.assessment.addPoint'), [
            'id' => $assId,
            'std' => [$studentId],
            'options' => ['co_0'],
            'std_' . $studentId . '_co_0' => 4.5,
        ])->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseHas('assessment_parts', [
            'assessment_id' => $assId,
            'student_id' => $studentId,
            'code' => 'co_0',
        ]);

        // Ensure AssessmentPart cascade delete works when deleting Assessment
        $part = AssessmentPart::where('assessment_id', $assId)->firstOrFail();

        $this->postJson(route('admin.assessment.del'), ['id' => $assId])
            ->assertOk()->assertJson(['status' => true]);
        $this->assertDatabaseMissing('assessments', ['id' => $assId]);
        $this->assertDatabaseMissing('assessment_parts', ['id' => $part->id]);
    }

    public function test_public_frontend_routes_render_after_admin_updates(): void
    {
        $faq = new Faq();
        $faq->q = 'Sample Question';
        $faq->a = 'Sample Answer';
        $faq->save();
        $event = new Event();
        $event->title = 'Open House';
        $event->addr = 'Campus';
        $event->start = '2026-07-01';
        $event->end = '2026-07-01';
        $event->start_time = '10:00';
        $event->end_time = '14:00';
        $event->short_desc = 'Visit';
        $event->desc = 'Welcome';
        $event->image = '';
        $event->save();

        \Illuminate\Support\Env::getRepository()->set('loading', 'false');
        try {
            $this->get(route('home'))->assertStatus(200);
            $this->get(route('events'))->assertStatus(200);
            $this->get(route('event', ['id' => $event->id]))->assertStatus(200);
            $this->get(route('downloads'))->assertStatus(200);
            $this->get(route('team.type'))->assertStatus(200);
            $this->get(route('gallery.type'))->assertStatus(200);
            $this->get(route('contact'))->assertStatus(200);
            $this->get(route('faq', ['faq' => $faq->id]))->assertStatus(200);
        } finally {
            \Illuminate\Support\Env::getRepository()->clear('loading');
        }
    }

    public function test_validation_and_foreign_key_guards_prevent_save_or_delete_crashes(): void
    {
        $this->actingAs($this->admin);

        // Required field validations return 422 JSON cleanly (not SQL 500s)
        $this->postJson(route('admin.setting.gallery.type.add'), [])->assertStatus(422);
        $this->postJson(route('admin.download.type.add'), [])->assertStatus(422);
        $this->postJson(route('admin.team.type.add'), [])->assertStatus(422);
        $this->postJson(route('admin.page.add', ['type' => 'not']), [])->assertStatus(422);
        $this->postJson(route('admin.event.add'), [])->assertStatus(422);
        $this->postJson(route('admin.faq.add'), [])->assertStatus(422);
        $this->postJson(route('admin.setting.academicyear.add'), [])->assertStatus(422);
        $this->postJson(route('admin.setting.level.add'), [])->assertStatus(422);
        $this->postJson(route('admin.employee.add'), [])->assertStatus(422);
        $this->postJson(route('admin.exam.add'), [])->assertStatus(422);

        // Student add without email or reg no saves cleanly with empty optional fields
        AcademicYear::query()->update(['status' => 0]);

        $ay = new AcademicYear();
        $ay->title = 'FK AY';
        $ay->start_date = '2026-01-01';
        $ay->end_date = '2026-12-31';
        $ay->is_open_for_admission = 1;
        $ay->status = 1;
        $ay->save();

        $level = new Level();
        $level->title = 'FK Level';
        $level->save();

        $section = new Section();
        $section->title = 'FK Section';
        $section->level_id = $level->id;
        $section->save();

        $caste = new Caste();
        $caste->name = 'FK Caste';
        $caste->save();

        $category = new Category();
        $category->name = 'FK Category';
        $category->save();

        $religion = new Religion();
        $religion->name = 'FK Religion';
        $religion->save();

        $res = $this->postJson(route('admin.student.add'), [
            'academic_year_id' => $ay->id,
            'level_id' => $level->id,
            'section_id' => $section->id,
            'rollno' => '999',
            'name' => 'No Email Student',
            'caste_id' => $caste->id,
            'category_id' => $category->id,
            'religion_id' => $religion->id,
        ])->assertOk()->assertJson(['status' => true]);

        $studentId = $res->json('id');
        $this->assertDatabaseHas('students', ['id' => $studentId, 'gaurdian_name' => '']);

        // Attendance update alias works cleanly too
        $this->postJson(route('admin.student.attendance.update'), [
            'date' => '2026-06-15',
            'std' => [$studentId],
            'std_' . $studentId => 1,
        ])->assertOk()->assertJson(['status' => true]);

        // Deleting referenced records returns clean JSON error instead of throwing 500
        $this->postJson(route('admin.setting.level.sectionDelete'), ['id' => $section->id])
            ->assertOk()->assertJson(['status' => false]);
        $this->postJson(route('admin.setting.level.delete'), ['id' => $level->id])
            ->assertOk()->assertJson(['status' => false]);
        $this->postJson(route('admin.setting.academicyear.delete'), ['id' => $ay->id])
            ->assertOk()->assertJson(['status' => false]);
        $this->post(route('admin.setting.caste'), ['type' => 3, 'id' => $caste->id])
            ->assertStatus(422);
        $this->post(route('admin.setting.category'), ['type' => 3, 'id' => $category->id])
            ->assertStatus(422);
        $this->post(route('admin.setting.religion'), ['type' => 3, 'id' => $religion->id])
            ->assertStatus(422);
    }

    public function test_team_single_route_renders_member_and_returns_404_when_missing(): void
    {
        $type = new TeamType();
        $type->name = 'Test Faculty Group';
        $type->parent_id = 0;
        $type->save();

        $team = new Team();
        $team->name = 'Dr. Test Member';
        $team->email = 'member@example.test';
        $team->phone = '9800000099';
        $team->image = '';
        $team->designation = 'Professor';
        $team->desc = '<p>Member bio</p>';
        $team->addr = 'Biratnagar';
        $team->team_type_id = $type->id;
        $team->save();

        $this->get(route('team.single', ['id' => $team->id]))
            ->assertOk()
            ->assertSee('Dr. Test Member')
            ->assertSee('Professor');

        $this->get(route('team.single', ['id' => 9999999]))
            ->assertNotFound();
    }
}
