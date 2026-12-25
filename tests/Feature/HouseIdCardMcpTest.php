<?php

namespace Tests\Feature;

use App\Data;
use App\Models\AcademicYear;
use App\Models\House;
use App\Models\IdCardTemplate;
use App\Models\Level;
use App\Models\McpToken;
use App\Models\Page;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HouseIdCardMcpTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private array $preExistingUploads = [];

    protected function setUp(): void
    {
        parent::setUp();

        if (is_dir(public_path('uploads'))) {
            $this->preExistingUploads = array_map(fn ($f) => $f->getPathname(), File::allFiles(public_path('uploads')));
        }

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );
    }

    protected function tearDown(): void
    {
        if (is_dir(public_path('uploads'))) {
            foreach (File::allFiles(public_path('uploads')) as $f) {
                if (!in_array($f->getPathname(), $this->preExistingUploads, true)) {
                    @unlink($f->getPathname());
                }
            }
        }
        parent::tearDown();
    }

    public function test_house_crud_and_student_with_photo_and_house(): void
    {
        $this->actingAs($this->admin);

        // Create House
        $res = $this->post(route('admin.house.add'), [
            'name' => 'Sagarmatha Red',
            'code' => 'RED',
            'color' => '#dc2626',
            'motto' => 'Rise High',
            'active' => 1,
        ]);
        $res->assertRedirect(route('admin.house.index'));
        $house = House::where('name', 'Sagarmatha Red')->firstOrFail();

        // Update House
        $this->post(route('admin.house.update', $house), [
            'name' => 'Sagarmatha Crimson',
            'code' => 'CRM',
            'color' => '#b91c1c',
            'active' => 1,
        ])->assertRedirect(route('admin.house.index'));
        $this->assertSame('Sagarmatha Crimson', $house->fresh()->name);

        // Create Student with photo & house_id
        $ay = AcademicYear::first() ?? tap(new AcademicYear(), function ($a) {
            $a->title = '2083';
            $a->start_date = '2026-04-14';
            $a->end_date = '2027-04-13';
            $a->status = 1;
            $a->is_open_for_admission = 1;
            $a->save();
        });
        $level = Level::first() ?? tap(new Level(), function ($l) {
            $l->title = 'Grade 10';
            $l->save();
        });

        $photo = UploadedFile::fake()->image('student.jpg', 120, 120);
        $addRes = $this->post(route('admin.student.add'), [
            'academic_year_id' => $ay->id,
            'level_id' => $level->id,
            'name' => 'Test Photo Student',
            'gaurdian_name' => 'Test Guardian',
            'gender' => 1,
            'house_id' => $house->id,
            'photo' => $photo,
        ]);
        $addRes->assertOk()->assertJson(['status' => true]);
        $studentId = $addRes->json('id');
        $student = Student::findOrFail($studentId);
        $this->assertSame($house->id, $student->house_id);
        $this->assertNotEmpty($student->photo);

        // Detail page renders house & photo
        $this->get(route('admin.student.detail', ['id' => $student->id]))
            ->assertOk()
            ->assertSee('Sagarmatha Crimson');
    }

    public function test_id_card_designer_save_students_and_print_view(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.id-cards.index'))
            ->assertOk()
            ->assertSee('ID Card Generator');

        $saveRes = $this->postJson(route('admin.id-cards.templates.save'), [
            'name' => 'Modern House Card',
            'orientation' => 'landscape',
            'background_color' => '#ffffff',
            'elements' => json_encode(IdCardTemplate::defaultElements('landscape')),
            'is_default' => true,
        ]);
        $saveRes->assertOk()->assertJson(['status' => true]);
        $tplId = $saveRes->json('template.id');

        $house = House::create(['name' => 'Blue House', 'color' => '#2563eb', 'active' => true]);
        $student = new Student();
        $student->name = 'ID Card Student';
        $student->gaurdian_name = 'Guardian';
        $student->house_id = $house->id;
        $student->save();

        $this->postJson(route('admin.id-cards.students'), ['house_id' => $house->id])
            ->assertOk()
            ->assertJsonFragment(['student_name' => 'ID Card Student', 'house_name' => 'Blue House']);

        $this->get(route('admin.id-cards.print', ['template_id' => $tplId, 'student_ids' => $student->id]))
            ->assertOk()
            ->assertSee('ID Card Student')
            ->assertSee('Blue House');
    }

    public function test_token_gated_mcp_requires_valid_token_and_exposes_all_sidebar_and_page_tools(): void
    {
        // Unauthenticated fails
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])
            ->assertStatus(401);

        // Invalid token fails
        $this->withHeader('Authorization', 'Bearer invalid_token_123')
            ->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])
            ->assertStatus(401);

        // Valid token works
        $generated = McpToken::generate($this->admin, 'Test Suite Token');
        $plain = $generated['plainText'];

        $listRes = $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])
            ->assertOk();

        $toolNames = collect($listRes->json('result.tools'))->pluck('name')->all();

        // Every pageType in Data::pageTypes has its own dedicated tool
        foreach (array_keys(Data::pageTypes) as $typeKey) {
            $this->assertContains('page_' . $typeKey, $toolNames, "Missing dedicated MCP tool page_{$typeKey}");
        }

        // Core, House, ID Card, Student, Billing, Accounting, Front settings tools present
        foreach ([
            'admin_dashboard', 'students', 'houses', 'id_cards',
            'billing_dashboard', 'billing_fee_structures', 'billing_payments',
            'accounting_dashboard', 'accounting_vouchers', 'accounting_trial_balance',
            'setting_sharing', 'setting_homepage', 'setting_faqs', 'setting_menus', 'setting_popups',
            'mcp_tokens',
        ] as $expected) {
            $this->assertContains($expected, $toolNames);
        }

        // Call houses tool via MCP
        $houseCall = $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->postJson('/mcp', [
                'jsonrpc' => '2.0',
                'id' => 2,
                'method' => 'tools/call',
                'params' => [
                    'name' => 'houses',
                    'arguments' => [
                        'action' => 'create',
                        'data' => ['name' => 'MCP Green House', 'color' => '#16a34a'],
                    ],
                ],
            ])->assertOk();
        $this->assertFalse($houseCall->json('result.isError'));
        $this->assertDatabaseHas('houses', ['name' => 'MCP Green House']);

        // Call page_not (Notice) tool via MCP — scoped to type='not'
        $noticeCall = $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->postJson('/mcp', [
                'jsonrpc' => '2.0',
                'id' => 3,
                'method' => 'tools/call',
                'params' => [
                    'name' => 'page_not',
                    'arguments' => [
                        'action' => 'create',
                        'data' => ['title' => 'MCP Holiday Notice', 'short_desc' => 'Short', 'desc' => 'Body'],
                    ],
                ],
            ])->assertOk();
        $this->assertFalse($noticeCall->json('result.isError'));
        $this->assertDatabaseHas('pages', ['type' => 'not', 'title' => 'MCP Holiday Notice']);

        // Scoped token enforcement
        $scoped = McpToken::generate($this->admin, 'ReadOnly Dashboard', ['admin_dashboard']);
        $this->withHeader('Authorization', 'Bearer ' . $scoped['plainText'])
            ->postJson('/mcp', [
                'jsonrpc' => '2.0',
                'id' => 4,
                'method' => 'tools/call',
                'params' => ['name' => 'students', 'arguments' => ['action' => 'list']],
            ])
            ->assertStatus(403);

        // Revoked token is rejected
        $generated['model']->update(['is_active' => false]);
        $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 5, 'method' => 'tools/list'])
            ->assertStatus(401);
    }

    public function test_mcp_token_admin_ui_lifecycle(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.mcp-tokens.index'))->assertOk()->assertSee('Create MCP Token');

        $this->post(route('admin.mcp-tokens.store'), [
            'name' => 'UI Created Token',
            'abilities' => '*',
        ])->assertRedirect(route('admin.mcp-tokens.index'));

        $token = McpToken::where('name', 'UI Created Token')->firstOrFail();
        $this->assertTrue($token->is_active);

        $this->post(route('admin.mcp-tokens.toggle', $token))->assertRedirect(route('admin.mcp-tokens.index'));
        $this->assertFalse($token->fresh()->is_active);

        $this->post(route('admin.mcp-tokens.delete', $token))->assertRedirect(route('admin.mcp-tokens.index'));
        $this->assertDatabaseMissing('mcp_tokens', ['id' => $token->id]);
    }

    public function test_full_manual_pages_render_all_new_sections(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.manual.index'))
            ->assertOk()
            ->assertSee('House System')
            ->assertSee('ID Card Generator')
            ->assertSee('Token-Gated MCP Server')
            ->assertSee('Billing')
            ->assertSee('Accounting');

        foreach (['students', 'houses', 'id-cards', 'school-attendance', 'exams-assessments', 'billing', 'accounting', 'hr-settings', 'mcp-server'] as $slug) {
            $this->get(route('admin.manual.show', $slug))->assertOk();
        }
    }
}
