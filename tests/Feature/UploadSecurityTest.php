<?php

namespace Tests\Feature;

use App\Models\Popup;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UploadSecurityTest extends TestCase
{
    use DatabaseTransactions;

    private array $preExisting = [];

    protected function setUp(): void
    {
        parent::setUp();

        if (is_dir(public_path('uploads'))) {
            $this->preExisting = array_map(fn ($f) => $f->getPathname(), File::allFiles(public_path('uploads')));
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Admin', 'password' => Hash::make('admin'), 'role' => 1]
        );
        $this->post(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'admin',
            'me' => '1',
        ]);
    }

    protected function tearDown(): void
    {
        if (is_dir(public_path('uploads'))) {
            foreach (File::allFiles(public_path('uploads')) as $f) {
                if (!in_array($f->getPathname(), $this->preExisting, true)) {
                    @unlink($f->getPathname());
                }
            }
        }
        parent::tearDown();
    }

    private function newUploads(): array
    {
        if (!is_dir(public_path('uploads'))) {
            return [];
        }

        return array_values(array_diff(
            array_map(fn ($f) => $f->getPathname(), File::allFiles(public_path('uploads'))),
            $this->preExisting
        ));
    }

    public function test_php_code_disguised_as_jpg_is_rejected(): void
    {
        $before = Popup::count();
        $fake = UploadedFile::fake()->createWithContent('evil.jpg', '<?php echo 1; ?>');

        $this->from(route('admin.setting.popup.add'))
            ->post(route('admin.setting.popup.add'), ['image' => $fake, 'url' => 'http://x.test'])
            ->assertRedirect(route('admin.setting.popup.add'))
            ->assertSessionHasErrors('file');

        $this->assertSame($before, Popup::count());
        $this->assertSame([], $this->newUploads());
    }

    public function test_json_request_gets_422(): void
    {
        $fake = UploadedFile::fake()->createWithContent('evil.jpg', '<?php echo 1; ?>');

        $this->postJson(route('admin.setting.popup.add'), ['image' => $fake])
            ->assertStatus(422);

        $this->assertSame([], $this->newUploads());
    }

    public function test_double_extension_and_php_extension_are_rejected(): void
    {
        foreach (['shell.php.jpg', 'shell.jpg.php', 'shell.phtml', '.htaccess'] as $name) {
            $image = UploadedFile::fake()->image($name, 50, 50);
            $this->postJson(route('admin.setting.popup.add'), ['image' => $image])
                ->assertStatus(422);
        }
        $this->assertSame([], $this->newUploads());
    }

    public function test_php_payload_appended_to_real_image_is_rejected(): void
    {
        $real = UploadedFile::fake()->image('p.jpg', 50, 50);
        $content = file_get_contents($real->getRealPath()) . "\n<?php system(\$_GET['c']); ?>";
        $poly = UploadedFile::fake()->createWithContent('poly.jpg', $content);

        $this->postJson(route('admin.setting.popup.add'), ['image' => $poly])->assertStatus(422);
        $this->assertSame([], $this->newUploads());
    }

    public function test_real_image_still_uploads(): void
    {
        $before = Popup::count();

        $this->post(route('admin.setting.popup.add'), [
            'image' => UploadedFile::fake()->image('ok.jpg', 400, 400),
            'url' => 'http://x.test',
        ])->assertSessionHasNoErrors();

        $this->assertSame($before + 1, Popup::count());
        $this->assertCount(1, $this->newUploads());
    }
}
