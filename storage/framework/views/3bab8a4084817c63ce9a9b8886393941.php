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
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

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

        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    </body>
</html>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/components/layouts/app.blade.php ENDPATH**/ ?>