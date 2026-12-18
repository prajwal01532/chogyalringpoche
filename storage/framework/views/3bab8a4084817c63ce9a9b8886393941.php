<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'description' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => null, 'description' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
    <?php echo \App\Support\BrowserTimezone::SCRIPT; ?>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        
        <script>
            (function () {
                try { if (localStorage.getItem('site-theme') === 'dark') document.documentElement.setAttribute('data-theme', 'dark'); } catch (e) {}
                window.toggleSiteTheme = function () {
                    var root = document.documentElement, dark = root.getAttribute('data-theme') !== 'dark';
                    root.classList.add('theme-switching');
                    if (dark) root.setAttribute('data-theme', 'dark'); else root.removeAttribute('data-theme');
                    try { localStorage.setItem('site-theme', dark ? 'dark' : 'light'); } catch (e) {}
                    setTimeout(function () { root.classList.remove('theme-switching'); }, 350);
                };
            })();
        </script>

        <?php
            // 1. Determine Title
            $pageTitle = $title;
            if (empty($pageTitle) && isset($settings) && is_array($settings)) {
                // Check if title is passed as slot variable
            }

            $currentRoute = request()->route()?->getName();
            if (empty($pageTitle)) {
                if ($currentRoute === 'home') {
                    $pageTitle = 'Home';
                } elseif ($currentRoute === 'about') {
                    $pageTitle = 'About Chogyal Rinpoche';
                } elseif (str_starts_with($currentRoute ?? '', 'project')) {
                    $pageTitle = 'BIA Projects & Initiatives';
                } elseif (str_starts_with($currentRoute ?? '', 'events')) {
                    $pageTitle = 'Teachings & Events Calendar';
                } elseif (str_starts_with($currentRoute ?? '', 'support')) {
                    $pageTitle = 'Support BIA Foundation';
                } elseif ($currentRoute === 'contact') {
                    $pageTitle = 'Contact & Global Bases';
                } elseif ($currentRoute === 'media') {
                    $pageTitle = 'Media, Videos & Albums';
                } elseif (str_starts_with($currentRoute ?? '', 'blog')) {
                    $pageTitle = 'Spiritual Blogs & Articles';
                } else {
                    $pageTitle = 'Spiritual Teachings';
                }
            }

            // Append branding to reach 50-60 characters for a green mark
            if (strlen($pageTitle) < 50) {
                if (stripos($pageTitle, 'Chogyal Rinpoche') === false) {
                    $pageTitle = $pageTitle . ' — Chogyal Rinpoche';
                }
            }
            if (strlen($pageTitle) < 50) {
                if (stripos($pageTitle, 'Wisdom') === false && stripos($pageTitle, 'Compassion') === false) {
                    $pageTitle = $pageTitle . ' — Wisdom & Compassion';
                }
            }
            if (strlen($pageTitle) < 50) {
                $pageTitle = $pageTitle . ' in Action';
            }
            if (strlen($pageTitle) < 50) {
                $pageTitle = $pageTitle . ' | Official Site';
            }

            // Limit to max 60 chars
            if (strlen($pageTitle) > 60) {
                $pageTitle = substr($pageTitle, 0, 57) . '...';
            }

            // 2. Determine Description (120-150 characters)
            $pageDesc = $description;
            if (empty($pageDesc)) {
                if ($currentRoute === 'home') {
                    $pageDesc = 'Welcome to the official website of Chogyal Rinpoche. Explore spiritual teachings, public talk events, and compassion-led community programs.';
                } elseif ($currentRoute === 'about') {
                    $pageDesc = 'Learn about Chogyal Rinpoche’s life journey, the East-West legacy, and the humanitarian work of the BIA Foundation and Sertshang Home.';
                } elseif (str_starts_with($currentRoute ?? '', 'project')) {
                    $pageDesc = 'Discover BIA Foundation’s initiatives including the BIA Institute, Sertshang Home, Bodhisattva School, and Rural Education Support program.';
                } elseif (str_starts_with($currentRoute ?? '', 'events')) {
                    $pageDesc = 'Join upcoming retreats, seminars, workshops, and meditation teachings with Chogyal Rinpoche. Keep track of global spiritual events.';
                } elseif (str_starts_with($currentRoute ?? '', 'support')) {
                    $pageDesc = 'Support BIA Foundation’s mission of active compassion through donations, corporate sponsorships, and volunteer opportunities.';
                } elseif ($currentRoute === 'contact') {
                    $pageDesc = 'Get in touch with the team and discover our global bases in Kathmandu, Zurich, and Kalimpong. Send a message to our support hubs.';
                } elseif ($currentRoute === 'media') {
                    $pageDesc = 'Watch filmed retreats, listen to sacred chants albums, and access audio-visual teachings by Chogyal Rinpoche online.';
                } elseif (str_starts_with($currentRoute ?? '', 'blog')) {
                    $pageDesc = 'Read inspiring blogs, essays, and spiritual articles on Buddhist philosophy, mind training, and compassion by Chogyal Rinpoche.';
                } else {
                    $pageDesc = 'Discover the spiritual teachings, humanitarian initiatives, and community projects of Chogyal Rinpoche, dedicated to active compassion.';
                }
            }

            // Ensure description length is optimal for SEO (120-150 characters)
            if (strlen($pageDesc) < 120) {
                $pageDesc = $pageDesc . ' Discover the official platform to connect, support, and practice active compassion today.';
            }
            if (strlen($pageDesc) > 150) {
                $pageDesc = substr($pageDesc, 0, 147) . '...';
            }
        ?>

        <title><?php echo e($pageTitle); ?></title>
        <meta name="description" content="<?php echo e($pageDesc); ?>">

        <!-- Canonical URL -->
        <link rel="canonical" href="<?php echo e(url()->current()); ?>" />

        <!-- Robots Tags -->
        <meta name="robots" content="index, follow">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500;1,600&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
            <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <link rel="stylesheet" href="<?php echo e(asset('css/theme-dark.css')); ?>?v=<?php echo e(@filemtime(public_path('css/theme-dark.css'))); ?>">
        <style>
            .theme-toggle { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; padding: 0; border-radius: 10px; border: 1px solid rgba(44,37,32,0.12); background: rgba(255,251,247,0.6); color: #2C2520; cursor: pointer; transition: color 0.2s, border-color 0.2s, background 0.2s; flex: none; }
            .theme-toggle:hover { color: #D87C2E; border-color: rgba(216,124,46,0.35); }
            .theme-toggle:focus-visible { outline: 2px solid #D87C2E; outline-offset: 2px; }
            .theme-toggle-sun { display: none; }
            html[data-theme="dark"] .theme-toggle { background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.14); color: #EFE8DF; }
            html[data-theme="dark"] .theme-toggle:hover { color: #E39A57; border-color: rgba(216,124,46,0.5); }
            html[data-theme="dark"] .theme-toggle-moon { display: none; }
            html[data-theme="dark"] .theme-toggle-sun { display: block; }
            /* Header menu links: near-black, orange on hover. In dark mode a soft beige, never bright white. */
            #main-nav .nav-link { color: rgba(12,12,12,0.9); transition: color 0.3s; }
            #main-nav .nav-link:hover, #main-nav .nav-link:focus-visible { color: #D87C2E; }
            html[data-theme="dark"] #main-nav .nav-link, html[data-theme="dark"] #main-nav .nav-sub { color: #B3A698 !important; }
            html[data-theme="dark"] #main-nav .nav-link:hover, html[data-theme="dark"] #main-nav .nav-sub:hover { color: #D87C2E !important; }
            /* a short cross-fade while the theme switches */
            html.theme-switching, html.theme-switching *, html.theme-switching *::before, html.theme-switching *::after { transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important; }
        </style>
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    </head>
    <body class="font-inter antialiased bg-[#F7F1E8] text-primary-900">
        
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('components.navigation', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-210134987-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

        <main>
            <?php echo e($slot); ?>

        </main>

        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('components.footer', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-210134987-1', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard('student')->check()): ?>
            <?php echo $__env->make('student.partials.chat', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    </body>
</html>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/components/layouts/app.blade.php ENDPATH**/ ?>