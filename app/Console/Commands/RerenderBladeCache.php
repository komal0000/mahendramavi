<?php

namespace App\Console\Commands;

use App\Models\Page;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class RerenderBladeCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blade:rerender
                            {--only=* : Render only the given fragments (menu, popup, slider, notice, meta, social, copy, footer)}
                            {--clear : Also clear the compiled Blade views after rendering}
                            {--no-rewrite : Do not rewrite old app URLs to APP_URL}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Re-render all cached frontend Blade fragments (menu, popup, slider, notice, meta, social, copy, footer) from the database';

    /**
     * Setting keys used by the generated social/copy fragments.
     */
    private const SOCIAL_KEYS = ['Facebook', 'Twitter', 'Instagram', 'Youtube', 'LinkedIN'];

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $fragments = $this->fragments();
        $order = array_keys($fragments);

        $only = collect($this->option('only') ?: [])
            ->flatMap(fn ($value) => explode(',', (string) $value))
            ->map(fn ($value) => strtolower(trim($value)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $unknown = array_values(array_diff($only, $order));
        if ($unknown !== []) {
            $this->error('Unknown fragment(s): ' . implode(', ', $unknown));
            $this->line('Available: ' . implode(', ', $order));

            return self::FAILURE;
        }

        // The footer fragment embeds the rendered social/copy fragments, so when
        // either one is regenerated the footer has to be regenerated too.
        if ($only !== []) {
            if ((in_array('social', $only, true) || in_array('copy', $only, true))
                && !in_array('footer', $only, true)) {
                $only[] = 'footer';
            }
            // Always run in canonical order (social/copy before footer).
            $only = array_values(array_intersect($order, array_unique($only)));
        }

        $rendered = 0;
        $failed = 0;

        $this->info('Re-rendering cached frontend Blade fragments...');

        foreach ($only !== [] ? $only : $order as $key) {
            $renderer = $fragments[$key];

            try {
                [$path, $content] = $renderer();

                $rewritten = 0;
                if (!$this->option('no-rewrite')) {
                    [$content, $rewritten] = $this->rewriteUrls($content);
                }

                writeToBladeFile($path, $content);

                $file = resource_path('views/' . str_replace('.', '/', $path) . '.blade.php');
                clearstatcache(true, $file);

                if (!is_file($file) || file_get_contents($file) !== $content) {
                    throw new \RuntimeException('file could not be verified after writing');
                }

                $this->line(sprintf(
                    '  <fg=green>✓</> %-7s → resources/views/%s.blade.php (%d bytes%s)',
                    $key,
                    str_replace('.', '/', $path),
                    strlen($content),
                    $rewritten > 0 ? ", {$rewritten} URL(s) rewritten" : ''
                ));
                $rendered++;
            } catch (Throwable $e) {
                $failed++;
                $this->error(sprintf('  ✗ %-7s %s', $key, $e->getMessage()));
            }
        }

        if ($this->option('clear')) {
            $this->call('view:clear');
        }

        $this->newLine();
        $this->info(sprintf(
            'Done: %d fragment(s) rendered%s.',
            $rendered,
            $failed > 0 ? ", {$failed} failed" : ''
        ));

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }

    /**
     * Replace old app/production hosts in generated HTML with the current APP_URL.
     *
     * External links (facebook, instagram, puexam, pufoe, ...) are intentionally
     * left untouched; only the app's own hosts are rewritten.
     *
     * @return array{0: string, 1: int} [rewritten content, replacement count]
     */
    private function rewriteUrls(string $content): array
    {
        $target = rtrim((string) config('app.url'), '/');

        if ($target === '') {
            return [$content, 0];
        }

        $patterns = [
            '~https?://(?:www\.|test\.)?puse\.edu\.np(?![A-Za-z0-9.\-])~i',
            '~https?://(?:www\.)?127\.0\.0\.1(?::\d+)?(?![A-Za-z0-9.\-])~i',
            '~https?://localhost(?::\d+)?(?![A-Za-z0-9.\-])~i',
        ];

        $count = 0;

        foreach ($patterns as $pattern) {
            $content = (string) preg_replace_callback(
                $pattern,
                function () use ($target, &$count) {
                    $count++;

                    return $target;
                },
                $content
            );
        }

        return [$content, $count];
    }

    /**
     * Map of cache fragment => renderer closure returning [blade path, html].
     *
     * @return array<string, callable>
     */
    private function fragments(): array
    {
        return [
            'menu' => function () {
                return ['front.cache.menu', view('admin.menu.template')->render()];
            },

            'popup' => function () {
                $popup = DB::table('popups')->where('active', 1)->first();

                return ['front.cache.popup', view('admin.setting.popup.template', compact('popup'))->render()];
            },

            'slider' => function () {
                $sliders = DB::table('sliders')->get();

                return ['front.cache.home.slider', view('admin.setting.slider.template', compact('sliders'))->render()];
            },

            'notice' => function () {
                $notices = Page::where('type', 'not')->latest()->take(8)->get(['id', 'title', 'updated_at']);

                return ['front.cache.home.notice', view('theme1.pages.home.notice', compact('notices'))->render()];
            },

            'meta' => function () {
                return ['theme1.includes.meta', view('admin.setting.template.meta')->render()];
            },

            'social' => function () {
                $curdata = [];
                foreach (self::SOCIAL_KEYS as $key) {
                    $curdata[$key] = getSetting('social_' . $key, true) ?? '';
                }

                return ['front.layout.social', view('admin.setting.template.social', compact('curdata'))->render()];
            },

            'copy' => function () {
                $curdata = [
                    'copyright' => getSetting('copy_copyright', true) ?? '',
                ];

                return ['front.layout.copy', view('admin.setting.template.copy', compact('curdata'))->render()];
            },

            'footer' => function () {
                $footer1 = getSetting('footer1') ?? (object) ['desc' => '', 'links' => [], 'title' => ''];
                $footer2 = getSetting('footer2') ?? [];
                $footer3 = getSetting('footer3') ?? [];
                $footer4 = getSetting('footer4', true) ?? '';

                return ['front.layout.footer', view('admin.setting.template.footer', compact('footer1', 'footer2', 'footer3', 'footer4'))->render()];
            },
        ];
    }
}
