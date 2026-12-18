<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Language switcher
Route::post('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'zh'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('locale.switch');


Route::get('/about', \App\Livewire\About::class);

Route::get('/project', \App\Livewire\Project::class)->name('project');

Route::get('/project/{slug}', function ($slug) {
    $allProjects = \App\Models\Project::all()->keyBy('slug');
    $project = \App\Models\Project::where('slug', $slug)->firstOrFail();
    return view('project-detail', compact('project', 'allProjects', 'slug'));
})->name('project.detail');

Route::get('/projects', function () {
    return redirect()->route('project');
});

Route::get('/events', \App\Livewire\Events::class)->name('events.index');

Route::get('/events/{slug}', function ($slug) {
    $events = config('events', []);
    if (array_key_exists($slug, $events)) {
        $data = $events[$slug];
        $event = (object) [
            'title' => $data['title'],
            'description' => is_array($data['content'] ?? null) ? implode("\n\n", $data['content']) : ($data['excerpt'] ?? ''),
            'event_date' => $data['date'] ?? now()->format('Y-m-d'),
            'location' => $data['details']['Location'] ?? 'Kathmandu, Nepal',
            'category' => $data['category'] ?? 'Event',
            'image_url' => !empty($data['image']) ? asset($data['image']) : asset('images/meditation-practice.png'),
            'link' => '#',
            'details' => $data['details'] ?? [],
        ];
    } else {
        $dbEvent = \App\Models\Event::where('id', $slug)->orWhere('title', 'LIKE', '%' . str_replace('-', '%', $slug) . '%')->first();
        if ($dbEvent) {
            $event = $dbEvent;
        } else {
            $event = (object) [
                'title' => ucwords(str_replace('-', ' ', $slug)),
                'description' => 'Join Chogyal Rinpoche for teachings, retreats, and community gatherings designed to cultivate awareness and compassion.',
                'event_date' => now(),
                'location' => 'Kathmandu, Nepal',
                'category' => 'Teaching',
                'image_url' => asset('images/meditation-practice.png'),
                'link' => '#',
                'details' => [],
            ];
        }
    }
    return view('event-detail', compact('event', 'slug'));
})->name('events.show');

Route::get('/support-bia/donations', function () {
    $settings = \App\Models\SiteContent::all()->pluck('value', 'key')->toArray();
    $imageKeys = \App\Models\SiteContent::where('type', 'image')->pluck('key')->toArray();
    foreach ($imageKeys as $key) {
        if (isset($settings[$key])) {
            $settings[$key] = \App\Models\SiteContent::getValue($key);
        }
    }
    return view('support-bia.donations', compact('settings'));
})->name('support.donations');

Route::get('/support-bia/corporate', function () {
    $settings = \App\Models\SiteContent::all()->pluck('value', 'key')->toArray();
    $imageKeys = \App\Models\SiteContent::where('type', 'image')->pluck('key')->toArray();
    foreach ($imageKeys as $key) {
        if (isset($settings[$key])) {
            $settings[$key] = \App\Models\SiteContent::getValue($key);
        }
    }
    return view('support-bia.corporate', compact('settings'));
})->name('support.corporate');

Route::get('/contact', \App\Livewire\Contact::class)->name('contact');

Route::get('/media', \App\Livewire\Media::class)->name('media');

Route::get('/media/{type}/{index}', function ($type, $index) {
    if (!in_array($type, ['podcast', 'retreat', 'album'])) {
        abort(404);
    }
    
    $settings = \App\Models\SiteContent::all()->pluck('value', 'key')->toArray();
    $imageKeys = \App\Models\SiteContent::where('type', 'image')->pluck('key')->toArray();
    foreach ($imageKeys as $key) {
        if (isset($settings[$key])) {
            $settings[$key] = \App\Models\SiteContent::getValue($key);
        }
    }
    
    $getSetting = function($key, $default = null) use ($settings) {
        return $settings[$key] ?? $default;
    };
    
    $mediaItem = null;
    $relatedMedia = [];
    
    if ($type === 'podcast') {
        $titleKey = "podcast_{$index}_title";
        if (!isset($settings[$titleKey]) && $index > 3) {
            abort(404);
        }
        
        $podcasts = [
            ['title' => $getSetting('podcast_0_title', '10 Root Downfalls You Have Never Heard Of'), 'duration' => '34:12', 'img' => 'meditation-practice.png', 'desc' => 'Chogyal Rinpoche discusses moral restraint, karma, and key spiritual reflections from Chapter 13 of the Jewel Ornament of Liberation.', 'youtube_id' => 'RlouTu3c1pc'],
            ['title' => $getSetting('podcast_1_title', 'Moral Ethics Explained: Protecting the Precepts'), 'duration' => '41:08', 'img' => 'philosophy-practice.png', 'desc' => 'Chogyal Rinpoche explains moral ethics, receiving and protecting precepts, and integrating Buddhist ethics into daily life.', 'youtube_id' => 'StSRoQ90D80'],
            ['title' => $getSetting('podcast_2_title', 'Why Inner Purity Matters More Than Appearance'), 'duration' => '27:16', 'img' => 'compassion-practice.png', 'desc' => 'A profound teaching on inner transformation, mind purity, and cultivating genuine altruism over superficial appearances.', 'youtube_id' => 'fEbXwrAou7k'],
            ['title' => $getSetting('podcast_3_title', 'Bardo Days 8-12: Why Death Becomes Terrifying'), 'duration' => '32:45', 'img' => 'meditation-practice-2.png', 'desc' => 'An essential lesson from the Bardo Thödol on navigating fear, understanding visions of awareness, and preparing the mind for liberation.', 'youtube_id' => 'tvYhPOn1Itg'],
        ];
        
        $mediaItem = (object) [
            'type' => 'podcast',
            'type_label' => 'Spiritual Podcast',
            'title' => $settings[$titleKey] ?? ($podcasts[$index]['title'] ?? 'Mindfulness Teaching'),
            'duration' => $podcasts[$index]['duration'] ?? '34:12',
            'image' => 'images/' . ($podcasts[$index]['img'] ?? 'meditation-practice.png'),
            'description' => $podcasts[$index]['desc'] ?? 'A powerful teaching by Chogyal Rinpoche on cultivating awareness, emotional stability, and compassionate wisdom in everyday life.',
            'youtube_id' => $podcasts[$index]['youtube_id'] ?? 'RlouTu3c1pc',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
        ];
        
        for ($i = 0; $i < 4; $i++) {
            if ($i != $index) {
                $relatedMedia[] = (object) [
                    'title' => $settings["podcast_{$i}_title"] ?? ($podcasts[$i]['title'] ?? 'Mindfulness Teaching'),
                    'duration' => $podcasts[$i]['duration'] ?? '34:12',
                    'image' => 'images/' . ($podcasts[$i]['img'] ?? 'meditation-practice.png'),
                    'url' => route('media.detail', ['type' => 'podcast', 'index' => $i]),
                ];
            }
        }
    } elseif ($type === 'retreat') {
        $titleKey = "retreat_{$index}_title";
        if (!isset($settings[$titleKey]) && $index > 3) {
            abort(404);
        }
        
        $retreats = [
            ['title' => $getSetting('retreat_0_title', 'The Downfalls That Lead to Hell Realms'), 'duration' => '46:00', 'place' => $getSetting('retreat_0_place', __('site.media_page.retreats.0.place')), 'kind' => $getSetting('retreat_0_kind', __('site.media_page.retreats.0.kind')), 'img' => 'herosection.png', 'desc' => 'A recorded teaching from Chapter 13 of the Jewel Ornament. Chogyal Rinpoche guides practitioners through moral restraint and deep inner awareness.', 'youtube_id' => 'nEzsoHvG224'],
            ['title' => $getSetting('retreat_1_title', '58 Wrathful Deities in the Bardo: Fear or Enlightenment?'), 'duration' => '58:15', 'place' => $getSetting('retreat_1_place', __('site.media_page.retreats.1.place')), 'kind' => $getSetting('retreat_1_kind', __('site.media_page.retreats.1.kind')), 'img' => 'philosophy-practice.png', 'desc' => 'Recorded live during a Bardo Thödol retreat. Rinpoche discusses the 58 wrathful deities, fear, and recognizing the primordial nature of mind.', 'youtube_id' => 'ppatvDomwXE'],
            ['title' => $getSetting('retreat_2_title', 'Why Your Intention Matters More Than Rules'), 'duration' => '1:12:09', 'place' => $getSetting('retreat_2_place', __('site.media_page.retreats.2.place')), 'kind' => $getSetting('retreat_2_kind', __('site.media_page.retreats.2.kind')), 'img' => 'meditation-practice.png', 'desc' => 'A teaching on intention and motivation in Mahayana Buddhism. Rinpoche outlines how pure motivation transforms every daily action into spiritual practice.', 'youtube_id' => 'TcAH0D89yrs'],
            ['title' => $getSetting('retreat_3_title', 'What Happens on the 7th Day After Death?'), 'duration' => '35:47', 'place' => $getSetting('retreat_3_place', __('site.media_page.retreats.3.place')), 'kind' => $getSetting('retreat_3_kind', __('site.media_page.retreats.3.kind')), 'img' => 'compassion-practice.png', 'desc' => 'A profound session on the Bardo of dying, explaining visions of light and awareness on the seventh day.', 'youtube_id' => 'obsc_z15s4A'],
        ];
        
        $mediaItem = (object) [
            'type' => 'retreat',
            'type_label' => 'Filmed Retreat / Teaching',
            'title' => $settings[$titleKey] ?? ($retreats[$index]['title'] ?? 'Retreat Teaching'),
            'duration' => $retreats[$index]['duration'] ?? '46:00',
            'image' => 'images/' . ($retreats[$index]['img'] ?? 'herosection.png'),
            'description' => $retreats[$index]['desc'] ?? 'A profound filmed retreat teaching by Chogyal Rinpoche. Watch and listen to guidelines on meditation, lineage practices, and spiritual growth.',
            'place' => $settings["retreat_{$index}_place"] ?? ($retreats[$index]['place'] ?? 'Kathmandu'),
            'kind' => $settings["retreat_{$index}_kind"] ?? ($retreats[$index]['kind'] ?? 'Meditation'),
            'youtube_id' => $retreats[$index]['youtube_id'] ?? 'nEzsoHvG224',
            'video_url' => 'https://www.youtube.com/watch?v=' . ($retreats[$index]['youtube_id'] ?? 'nEzsoHvG224'),
        ];
        
        for ($i = 0; $i < 4; $i++) {
            if ($i != $index) {
                $relatedMedia[] = (object) [
                    'title' => $settings["retreat_{$i}_title"] ?? ($retreats[$i]['title'] ?? 'Retreat Teaching'),
                    'duration' => $retreats[$i]['duration'] ?? '46:00',
                    'image' => 'images/' . ($retreats[$i]['img'] ?? 'herosection.png'),
                    'url' => route('media.detail', ['type' => 'retreat', 'index' => $i]),
                ];
            }
        }
    } elseif ($type === 'album') {
        $titleKey = "album_{$index}_title";
        if (!isset($settings[$titleKey]) && $index > 3) {
            abort(404);
        }
        
        $albums = [
            ['title' => $getSetting('album_0_title', 'Visions of Light & Awareness'), 'meta' => $getSetting('album_0_meta', __('site.media_page.albums.0.meta')), 'desc' => 'A sacred compilation of Bardo teachings and reflections spoken and chanted by Chogyal Rinpoche.', 'youtube_id' => 'obsc_z15s4A'],
            ['title' => $getSetting('album_1_title', '58 Deities & Sacred Chants'), 'meta' => $getSetting('album_1_meta', __('site.media_page.albums.1.meta')), 'desc' => 'Sacred lineage recitations and mantras dedicated to transforming fear into wisdom.', 'youtube_id' => 'ppatvDomwXE'],
            ['title' => $getSetting('album_2_title', 'Moral Ethics & Precept Recitations'), 'meta' => $getSetting('album_2_meta', __('site.media_page.albums.2.meta')), 'desc' => 'A collection of lineage prayers and moral ethics recitations from Chogyal Rinpoche.', 'youtube_id' => 'StSRoQ90D80'],
            ['title' => $getSetting('album_3_title', 'Purity of Mind & Inner Wisdom'), 'meta' => $getSetting('album_3_meta', __('site.media_page.albums.3.meta')), 'desc' => 'Spoken word teachings and gentle reflections on inner purity and mind training.', 'youtube_id' => 'fEbXwrAou7k'],
        ];
        
        $mediaItem = (object) [
            'type' => 'album',
            'type_label' => 'Sacred Chants Album',
            'title' => $settings[$titleKey] ?? ($albums[$index]['title'] ?? 'Sacred Chants'),
            'duration' => $settings["album_{$index}_meta"] ?? ($albums[$index]['meta'] ?? '6 Tracks'),
            'image' => 'images/meditation-practice.png',
            'description' => $albums[$index]['desc'] ?? 'A collection of sacred chants and sounds by Chogyal Rinpoche to uplift the spirit and calm the mind.',
            'youtube_id' => $albums[$index]['youtube_id'] ?? 'obsc_z15s4A',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
        ];
        
        for ($i = 0; $i < 4; $i++) {
            if ($i != $index) {
                $relatedMedia[] = (object) [
                    'title' => $settings["album_{$i}_title"] ?? ($albums[$i]['title'] ?? 'Sacred Chants'),
                    'duration' => $settings["album_{$i}_meta"] ?? ($albums[$i]['meta'] ?? '6 Tracks'),
                    'image' => 'images/meditation-practice.png',
                    'url' => route('media.detail', ['type' => 'album', 'index' => $i]),
                ];
            }
        }
    }
    
    return view('media-detail', compact('mediaItem', 'relatedMedia', 'settings'));
})->name('media.detail');

Route::get('/blogs', \App\Livewire\Blog::class)->name('blog.index');
Route::get('/blogs/{slug}', \App\Livewire\BlogDetail::class)->name('blog.detail');
Route::get('/blog', function () {
    return redirect()->route('blog.index');
});

Route::get('/sitemap.xml', function () {
    $appUrl = config('app.url');
    $currentUrl = url('/');
    if (empty($appUrl) || str_contains($appUrl, '127.0.0.1') || str_contains($appUrl, 'localhost') || str_contains($currentUrl, '127.0.0.1') || str_contains($currentUrl, 'localhost')) {
        $baseUrl = 'https://www.chogyalrinpoche.com';
    } else {
        $baseUrl = rtrim($appUrl ?: $currentUrl, '/');
    }

    $urls = [
        ['loc' => $baseUrl . '/', 'changefreq' => 'daily', 'priority' => '1.0'],
        ['loc' => $baseUrl . '/about', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/project', 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/events', 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/blogs', 'changefreq' => 'daily', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/media', 'changefreq' => 'weekly', 'priority' => '0.7'],
        ['loc' => $baseUrl . '/courses', 'changefreq' => 'weekly', 'priority' => '0.7'],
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

    try {
        foreach (\App\Models\Course::where('is_active', true)->pluck('slug') as $courseSlug) {
            $urls[] = ['loc' => $baseUrl . '/courses/' . $courseSlug, 'changefreq' => 'weekly', 'priority' => '0.7'];
        }
    } catch (\Throwable $e) {}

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

    return response($xml, 200, [
        'Content-Type' => 'application/xml',
    ]);
});

// Universal Route to serve uploaded storage files directly on both local and live hosting
Route::match(['get', 'head'], '/storage/{path}', function ($path) {
    $cleanPath = ltrim($path, '/');
    if (str_starts_with($cleanPath, 'storage/')) {
        $cleanPath = substr($cleanPath, 8);
    }

    // Never serve paid course workbooks (private disk) or anything outside the storage folders
    if (str_contains($cleanPath, '..') || str_starts_with($cleanPath, 'course-workbooks/') || str_starts_with($cleanPath, 'private/course-workbooks/')) {
        abort(404);
    }

    $candidatePaths = [
        public_path('storage/' . $cleanPath),
        storage_path('app/public/' . $cleanPath),
        storage_path('app/' . $cleanPath),
        storage_path('app/private/' . $cleanPath),
        public_path($cleanPath),
    ];

    foreach ($candidatePaths as $file) {
        if (file_exists($file) && !is_dir($file)) {
            return response()->file($file, [
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, HEAD, OPTIONS',
                'Access-Control-Expose-Headers' => 'Content-Length, Content-Type',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }
    }

    // Default transparent fallback image response so FilePond never freezes or hangs on missing files
    $transparentPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    return response($transparentPng, 200, [
        'Content-Type' => 'image/png',
        'Content-Length' => (string) strlen($transparentPng),
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, HEAD, OPTIONS',
        'Access-Control-Expose-Headers' => 'Content-Length, Content-Type',
    ]);
})->where('path', '.*');

Route::get('/courses', \App\Livewire\Courses::class)->name('courses.index');
Route::get('/courses/{slug}', \App\Livewire\CourseDetail::class)->name('courses.detail');

// Buying a course (Dodo Payments) and the buyer's password-free sign-in
Route::post('/courses/{slug}/buy', [\App\Http\Controllers\CoursePurchaseController::class, 'buy'])
    ->middleware('throttle:10,1')->name('courses.buy');
Route::get('/courses/{slug}/purchased', [\App\Http\Controllers\CoursePurchaseController::class, 'purchased'])->name('courses.purchased');

// The PDF workbook, for buyers only (private file, never served through /storage)
Route::get('/courses/{slug}/workbook', [\App\Http\Controllers\CourseWorkbookController::class, 'download'])
    ->middleware('throttle:30,1')->name('courses.workbook');

// Short links for social bios and keyword DMs, e.g. /c/tummo
Route::get('/c/{keyword}', [\App\Http\Controllers\CourseWorkbookController::class, 'short'])
    ->where('keyword', '[A-Za-z0-9-]{1,40}')->name('courses.short');

// Website user accounts: register / password sign-in / confirm email / forgot password
Route::prefix('my-courses')->controller(\App\Http\Controllers\StudentAuthController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('student.register');
    Route::post('/register', 'register')->middleware('throttle:5,1')->name('student.register.store');
    Route::post('/login', 'login')->middleware('throttle:10,1')->name('student.login');
    Route::get('/verify/{student}', 'verify')->middleware('signed')->name('student.verify');
    Route::get('/forgot-password', 'showForgot')->name('student.password.request');
    Route::post('/forgot-password', 'sendReset')->middleware('throttle:5,1')->name('student.password.email');
    Route::get('/reset-password/{token}', 'showReset')->name('student.password.reset');
    Route::post('/reset-password', 'reset')->middleware('throttle:10,1')->name('student.password.update');
});

// The user's own dashboard
Route::prefix('my-courses')->middleware('auth:student')->controller(\App\Http\Controllers\StudentDashboardController::class)->group(function () {
    Route::get('/', 'dashboard')->name('student.courses');
    Route::get('/messages/{message}', 'message')->whereNumber('message')->name('student.message');
    Route::post('/account', 'updateAccount')->name('student.account.update');
    Route::post('/avatar', 'updateAvatar')->middleware('throttle:10,1')->name('student.avatar.update');
    Route::post('/avatar/remove', 'removeAvatar')->name('student.avatar.remove');
});

// Phone/computer notifications for chat messages (see App\Http\Controllers\PushController, public/sw.js)
Route::controller(\App\Http\Controllers\PushController::class)->group(function () {
    Route::post('push/subscribe', 'subscribe')->middleware('throttle:30,1')->name('push.subscribe');
    Route::post('push/unsubscribe', 'unsubscribe')->middleware('throttle:30,1')->name('push.unsubscribe');
    Route::get('push/inbox', 'inbox')->middleware('throttle:120,1')->name('push.inbox');
    Route::get('admin/chat-alerts', 'adminAlerts')->middleware(['auth', 'throttle:120,1,chat-alerts'])->name('admin.chat.alerts');
});

// A file sent in a user's chat, opened from the admin Chats page (admins only)
Route::get('admin/chat-files/{message}', function (int $message) {
    $user = auth()->user();
    abort_unless($user && $user->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')), 403);
    $msg = \App\Models\ChatMessage::findOrFail($message);
    abort_unless($msg->hasAttachment(), 404);

    return \App\Http\Controllers\StudentChatController::serveAttachment($msg);
})->middleware(['auth', 'throttle:240,1,chat-file-admin'])->whereNumber('message')->name('admin.chat.file');

// The user's chat with Chogyal Rinpoche (chat box on the dashboard; admins answer in the admin panel)
Route::prefix('my-courses/chat')->middleware('auth:student')->controller(\App\Http\Controllers\StudentChatController::class)->group(function () {
    // Own rate-limit counters (3rd argument), so fast chat polling never uses up the sign-in limits
    Route::get('/', 'index')->middleware('throttle:150,1,chat-poll')->name('student.chat');
    Route::post('/', 'store')->middleware('throttle:20,1,chat-send')->name('student.chat.store');
    Route::post('/typing', 'typing')->middleware('throttle:60,1,chat-typing')->name('student.chat.typing');
    Route::post('/read', 'markRead')->middleware('throttle:60,1,chat-read')->name('student.chat.read');
    Route::post('/{message}/react', 'react')->whereNumber('message')->middleware('throttle:60,1,chat-act')->name('student.chat.react');
    Route::post('/{message}/remove', 'remove')->whereNumber('message')->middleware('throttle:60,1,chat-act')->name('student.chat.remove');
    Route::get('/{message}/file', 'file')->whereNumber('message')->middleware('throttle:120,1,chat-file')->name('student.chat.file');
    Route::post('/{message}/unsend', 'unsend')->whereNumber('message')->middleware('throttle:60,1,chat-act')->name('student.chat.unsend');
});

Route::prefix('my-courses')->controller(\App\Http\Controllers\StudentLoginController::class)->group(function () {
    Route::get('/sign-in', 'show')->name('student.sign-in');
    Route::post('/sign-in', 'send')->middleware('throttle:5,1')->name('student.sign-in.send');
    Route::get('/sign-in/{student}', 'verify')->middleware('signed')->name('student.sign-in.verify');
    Route::post('/sign-out', 'signOut')->name('student.sign-out');
});
