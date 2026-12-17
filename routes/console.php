<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sitemap:generate', function () {
    $appUrl = config('app.url');
    if (empty($appUrl) || str_contains($appUrl, '127.0.0.1') || str_contains($appUrl, 'localhost')) {
        $baseUrl = 'https://www.chogyalrinpoche.com';
    } else {
        $baseUrl = rtrim($appUrl, '/');
    }

    $urls = [
        ['loc' => $baseUrl . '/', 'changefreq' => 'daily', 'priority' => '1.0'],
        ['loc' => $baseUrl . '/about', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/project', 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/events', 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/blogs', 'changefreq' => 'daily', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/media', 'changefreq' => 'weekly', 'priority' => '0.7'],
        ['loc' => $baseUrl . '/support-bia/donations', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['loc' => $baseUrl . '/support-bia/corporate', 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['loc' => $baseUrl . '/contact', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ];

    $projectSlugs = array_keys(config('projects', []));
    if (class_exists(\App\Models\Project::class)) {
        try {
            $dbSlugs = \App\Models\Project::pluck('slug')->toArray();
            $projectSlugs = array_unique(array_merge($projectSlugs, $dbSlugs));
        } catch (\Throwable $e) {}
    }
    foreach ($projectSlugs as $slug) {
        if ($slug) {
            $urls[] = ['loc' => $baseUrl . '/project/' . $slug, 'changefreq' => 'weekly', 'priority' => '0.7'];
        }
    }

    $eventSlugs = array_keys(config('events', []));
    if (class_exists(\App\Models\Event::class)) {
        try {
            $dbEvents = \App\Models\Event::pluck('id')->toArray();
            $eventSlugs = array_unique(array_merge($eventSlugs, $dbEvents));
        } catch (\Throwable $e) {}
    }
    foreach ($eventSlugs as $slug) {
        if ($slug) {
            $urls[] = ['loc' => $baseUrl . '/events/' . $slug, 'changefreq' => 'weekly', 'priority' => '0.7'];
        }
    }

    foreach (['podcast', 'retreat', 'album'] as $type) {
        for ($i = 0; $i < 4; $i++) {
            $urls[] = ['loc' => $baseUrl . "/media/{$type}/{$i}", 'changefreq' => 'monthly', 'priority' => '0.6'];
        }
    }

    if (class_exists(\App\Models\BlogPost::class)) {
        try {
            $blogs = \App\Models\BlogPost::where('is_active', true)->get();
            foreach ($blogs as $blog) {
                if ($blog->slug) {
                    $urls[] = ['loc' => $baseUrl . '/blogs/' . $blog->slug, 'changefreq' => 'weekly', 'priority' => '0.7'];
                }
            }
        } catch (\Throwable $e) {}
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $url) {
        $xml .= '  <url>' . "\n";
        $xml .= '    <loc>' . htmlspecialchars($url['loc']) . '</loc>' . "\n";
        $xml .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
        $xml .= '    <priority>' . $url['priority'] . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";
    }
    $xml .= '</urlset>';

    file_put_contents(public_path('sitemap.xml'), $xml);
    $this->info('sitemap.xml generated successfully in public/ folder!');
})->purpose('Generate dynamic sitemap.xml file');
