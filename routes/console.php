<?php

use App\Support\AiMagazineCatalog;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('export:static {--base= : Subpath prefix such as /arkiva-edu} {--out=dist : Target directory}', function () {
    $rawBase = trim((string) $this->option('base'));
    $base = $rawBase === '' || $rawBase === '/' ? '' : '/'.trim($rawBase, '/');
    $outDir = base_path(trim((string) $this->option('out'), '/\\') ?: 'dist');

    if (! File::exists(public_path('build/manifest.json'))) {
        $this->error('Missing public/build/manifest.json. Run "npm run build" before exporting.');

        return 1;
    }

    File::deleteDirectory($outDir);
    File::ensureDirectoryExists($outDir);
    File::put($outDir.'/.nojekyll', '');

    foreach (['build', 'images'] as $dir) {
        if (File::isDirectory(public_path($dir))) {
            File::copyDirectory(public_path($dir), $outDir.'/'.$dir);
        }
    }
    foreach (['favicon.png', 'favicon.ico', 'robots.txt'] as $file) {
        if (File::exists(public_path($file))) {
            File::copy(public_path($file), $outDir.'/'.$file);
        }
    }

    $lwDist = base_path('vendor/livewire/livewire/dist');
    File::ensureDirectoryExists($outDir.'/vendor/livewire');
    foreach (['livewire.min.js', 'livewire.js'] as $lwFile) {
        if (File::exists($lwDist.'/'.$lwFile)) {
            File::copy($lwDist.'/'.$lwFile, $outDir.'/vendor/livewire/'.$lwFile);
        }
    }

    $sentinelOrigin = 'https://static-export.invalid';
    config([
        'app.static_export' => true,
        'app.static_base' => $base,
        'app.url' => $sentinelOrigin.$base,
        'app.asset_url' => $sentinelOrigin.$base,
    ]);
    URL::forceRootUrl($sentinelOrigin.$base);

    $count = 0;

    foreach (['en', 'id'] as $locale) {
        App::setLocale($locale);
        $issues = AiMagazineCatalog::all($locale);
        $localePrefix = $locale === 'id' ? '/id' : '';

        foreach ($issues as $slug => $currentIssue) {
            $html = view('student.magazine', [
                'issues' => $issues,
                'currentIssue' => $currentIssue,
            ])->render();

            $html = preg_replace('#https?:(?:\\\\*/)+static-export\.invalid#i', '', $html) ?? $html;

            $expectedScript = $base.'/vendor/livewire/livewire.min.js';
            if (! str_contains($html, $expectedScript)) {
                $this->error("Static export integrity error: missing {$expectedScript} in {$locale}/{$slug}");

                return 1;
            }
            if (str_contains($html, 'static-export.invalid')) {
                $this->error("Static export integrity error: unrewritten sentinel origin in {$locale}/{$slug}");

                return 1;
            }

            $relDir = $slug === 'ai-foundations'
                ? ltrim($localePrefix, '/')
                : ltrim($localePrefix.'/magazine/'.$slug, '/');

            $targetDir = $relDir === '' ? $outDir : $outDir.'/'.$relDir;
            File::ensureDirectoryExists($targetDir);
            File::put($targetDir.'/index.html', $html);
            $count++;

            if ($locale === 'en' && $slug === 'ai-foundations') {
                File::put($outDir.'/404.html', $html);
            }
        }
    }

    $this->info("Exported {$count} static HTML pages to {$outDir} (base: '".($base ?: '/')."').");

    return 0;
})->purpose('Export the 4 AI E-Magazine editions (EN & ID) as static HTML for GitHub Pages or Netlify');
