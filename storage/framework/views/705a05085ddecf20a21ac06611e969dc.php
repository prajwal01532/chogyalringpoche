<?php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.media_page.{$key}";
        if (App::getLocale() === 'zh' && Lang::has($transKey)) {
            return __($transKey);
        }
        return $settings[$key] ?? $default;
    };
?>
<div class="bg-[#FBF6EF] min-h-screen text-[#2C2520] font-sans" x-data="{ playerTab: 'audio', heroPlaying: false, playerPlaying: true }">

    <!-- ─── HERO ─── -->
    <section class="px-4 sm:px-6 pt-3 sm:pt-12 pb-3 sm:pb-16">
        <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-10 items-center">

            <!-- Hero image -->
            <div class="relative rounded-2xl overflow-hidden aspect-[16/9] sm:aspect-[4/3] shadow-md">
                <img src="<?php echo e($getSetting('media_hero_image', asset('images/herosection.png'))); ?>" alt="Chogyal Rinpoche" class="w-full h-full object-cover" />
                <a href="<?php echo e(route('media.detail', ['type' => 'retreat', 'index' => 0])); ?>" class="absolute inset-0 flex items-center justify-center group">
                    <span class="w-12 h-12 sm:w-16 sm:h-16 rounded-full border border-white/70 bg-black/20 backdrop-blur-sm flex items-center justify-center text-white group-hover:bg-black/35 group-hover:scale-105 transition">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                </a>
                <div class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 flex items-center gap-1.5 text-white text-[11px] sm:text-xs font-semibold drop-shadow">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.1-7-11a7 7 0 1114 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php echo e($getSetting('media_hero_place', __('site.media_page.retreats.0.place'))); ?>

                </div>
            </div>

            <!-- Hero copy -->
            <div class="space-y-2 sm:space-y-5 lg:pl-6">
                <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.25em] uppercase text-[#D87C2E]"><?php echo e($getSetting('hero_label', __('site.media_page.hero_label'))); ?></span>
                <h1 class="font-serif text-2xl sm:text-5xl font-medium text-[#2C2520] leading-[1.15]">
                    <?php echo $getSetting('hero_title', __('site.media_page.hero_title')); ?>

                </h1>
                <p class="text-xs sm:text-sm text-[#5C5248] leading-relaxed max-w-md">
                    <?php echo e($getSetting('hero_desc', __('site.media_page.hero_desc'))); ?>

                </p>
                <div class="flex items-center gap-2 sm:gap-4 pt-1">
                    <a href="#podcasts-section" @click.prevent="document.getElementById('podcasts-section').scrollIntoView({ behavior: 'smooth' })" class="inline-flex items-center gap-1.5 sm:gap-2 bg-[#D87C2E] text-white text-[11px] sm:text-xs font-bold uppercase tracking-wider px-4 sm:px-6 py-2 sm:py-3 rounded-full hover:bg-[#C36720] transition shadow-md cursor-pointer">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M9 3v6l4-3-4-3zM3 13a1 1 0 011-1h1v6H4a1 1 0 01-1-1v-4zm5-1h1a1 1 0 011 1v6a1 1 0 01-1 1H8v-8zm5 3a1 1 0 011-1h1v4a1 1 0 01-1 1h-1v-4z"/></svg>
                        <?php echo e($getSetting('listen_btn', __('site.media_page.listen_btn'))); ?>

                    </a>
                    <a href="#retreats-section" @click.prevent="document.getElementById('retreats-section').scrollIntoView({ behavior: 'smooth' })" class="inline-flex items-center gap-1.5 sm:gap-2 border border-[#2C2520]/20 text-[#2C2520] text-[11px] sm:text-xs font-bold uppercase tracking-wider px-4 sm:px-6 py-2 sm:py-3 rounded-full hover:border-[#2C2520]/40 hover:text-[#D87C2E] transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <?php echo e($getSetting('watch_btn', __('site.media_page.watch_btn'))); ?>

                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php
        $podcasts = [
            ['title' => $getSetting('podcast_0_title', __('site.media_page.podcasts.0.title')), 'duration' => '34:12', 'img' => 'meditation-practice.png'],
            ['title' => $getSetting('podcast_1_title', __('site.media_page.podcasts.1.title')), 'duration' => '41:08', 'img' => 'philosophy-practice.png'],
            ['title' => $getSetting('podcast_2_title', __('site.media_page.podcasts.2.title')), 'duration' => '27:16', 'img' => 'compassion-practice.png'],
            ['title' => $getSetting('podcast_3_title', __('site.media_page.podcasts.3.title')), 'duration' => '32:45', 'img' => 'meditation-practice-2.png'],
        ];

        $retreats = [
            ['title' => $getSetting('retreat_0_title', __('site.media_page.retreats.0.title')), 'duration' => '46:00', 'place' => $getSetting('retreat_0_place', __('site.media_page.retreats.0.place')), 'kind' => $getSetting('retreat_0_kind', __('site.media_page.retreats.0.kind')), 'img' => 'herosection.png'],
            ['title' => $getSetting('retreat_1_title', __('site.media_page.retreats.1.title')), 'duration' => '58:15', 'place' => $getSetting('retreat_1_place', __('site.media_page.retreats.1.place')), 'kind' => $getSetting('retreat_1_kind', __('site.media_page.retreats.1.kind')), 'img' => 'philosophy-practice.png'],
            ['title' => $getSetting('retreat_2_title', __('site.media_page.retreats.2.title')), 'duration' => '1:12:09', 'place' => $getSetting('retreat_2_place', __('site.media_page.retreats.2.place')), 'kind' => $getSetting('retreat_2_kind', __('site.media_page.retreats.2.kind')), 'img' => 'meditation-practice.png'],
            ['title' => $getSetting('retreat_3_title', __('site.media_page.retreats.3.title')), 'duration' => '35:47', 'place' => $getSetting('retreat_3_place', __('site.media_page.retreats.3.place')), 'kind' => $getSetting('retreat_3_kind', __('site.media_page.retreats.3.kind')), 'img' => 'compassion-practice.png'],
        ];

        $albums = [
            ['title' => $getSetting('album_0_title', __('site.media_page.albums.0.title')), 'meta' => $getSetting('album_0_meta', __('site.media_page.albums.0.meta'))],
            ['title' => $getSetting('album_1_title', __('site.media_page.albums.1.title')), 'meta' => $getSetting('album_1_meta', __('site.media_page.albums.1.meta'))],
            ['title' => $getSetting('album_2_title', __('site.media_page.albums.2.title')), 'meta' => $getSetting('album_2_meta', __('site.media_page.albums.2.meta'))],
            ['title' => $getSetting('album_3_title', __('site.media_page.albums.3.title')), 'meta' => $getSetting('album_3_meta', __('site.media_page.albums.3.meta'))],
        ];

        $tracks = [
            ['n' => 1, 'title' => $getSetting('track_0_title', __('site.media_page.tracks.0.title')), 'duration' => '03:12'],
            ['n' => 2, 'title' => $getSetting('track_1_title', __('site.media_page.tracks.1.title')), 'duration' => '09:18'],
            ['n' => 3, 'title' => $getSetting('track_2_title', __('site.media_page.tracks.2.title')), 'duration' => '12:45'],
            ['n' => 4, 'title' => $getSetting('track_3_title', __('site.media_page.tracks.3.title')), 'duration' => '10:22'],
            ['n' => 5, 'title' => $getSetting('track_4_title', __('site.media_page.tracks.4.title')), 'duration' => '07:23'],
            ['n' => 6, 'title' => $getSetting('track_5_title', __('site.media_page.tracks.5.title')), 'duration' => '13:00'],
        ];
    ?>

    <!-- ─── PODCASTS ─── -->
    <section id="podcasts-section" class="px-6 py-8">
        <div class="max-w-[1200px] mx-auto space-y-5">
            <div class="flex items-end justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 003-3V6a3 3 0 00-6 0v6a3 3 0 003 3zM19 11a7 7 0 01-14 0M12 18v3"/></svg>
                        <span class="text-[11px] font-bold tracking-[0.2em] uppercase text-[#D87C2E]"><?php echo e($getSetting('podcasts_label', __('site.media_page.podcasts_label'))); ?></span>
                    </div>
                    <p class="text-xs text-[#7E7367] mt-1.5"><?php echo e($getSetting('podcasts_desc', __('site.media_page.podcasts_desc'))); ?></p>
                </div>
                <a href="#" class="flex items-center gap-1 text-xs font-bold text-[#2C2520] hover:text-[#D87C2E] transition flex-none">
                    <?php echo e(__('site.media_page.view_all')); ?>

                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $podcasts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('media.detail', ['type' => 'podcast', 'index' => $loop->index])); ?>" class="bg-white rounded-xl overflow-hidden border border-[#2C2520]/[0.06] hover:border-[#D87C2E] transition shadow-sm group block">
                    <div class="relative aspect-[4/3] overflow-hidden">
                        <img src="<?php echo e(asset('images/'.$p['img'])); ?>" alt="<?php echo e($p['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/0 to-black/0"></div>
                        <span class="absolute top-2.5 right-2.5 bg-white/90 text-[#2C2520] text-[8px] font-bold tracking-widest uppercase px-2 py-1 rounded-full">Podcast</span>
                        <span class="absolute bottom-2.5 left-2.5 text-white text-[10px] font-bold"><?php echo e($p['duration']); ?></span>
                        <span class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-white/95 flex items-center justify-center text-[#D87C2E] shadow group-hover:scale-110 transition">
                            <svg class="w-3.5 h-3.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h3 class="font-serif text-sm font-bold text-[#2C2520] leading-snug group-hover:text-[#D87C2E] transition-colors"><?php echo e($p['title']); ?></h3>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#D87C2E]">
                            <?php echo e($getSetting('listen_btn', __('site.media_page.listen_btn'))); ?>

                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </span>
                    </div>
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ─── FILMED RETREATS ─── -->
    <section id="retreats-section" class="px-6 py-8">
        <div class="max-w-[1200px] mx-auto space-y-5">
            <div class="flex items-end justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="6" width="14" height="12" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 10l4-2v8l-4-2"/></svg>
                        <span class="text-[11px] font-bold tracking-[0.2em] uppercase text-[#D87C2E]"><?php echo e($getSetting('retreats_label', __('site.media_page.retreats_label'))); ?></span>
                    </div>
                    <p class="text-xs text-[#7E7367] mt-1.5"><?php echo e($getSetting('retreats_desc', __('site.media_page.retreats_desc'))); ?></p>
                </div>
                <a href="#" class="flex items-center gap-1 text-xs font-bold text-[#2C2520] hover:text-[#D87C2E] transition flex-none">
                    <?php echo e(__('site.media_page.view_all')); ?>

                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $retreats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('media.detail', ['type' => 'retreat', 'index' => $loop->index])); ?>" class="space-y-2.5 group block">
                    <div class="relative rounded-xl overflow-hidden aspect-[4/3] shadow-sm">
                        <img src="<?php echo e(asset('images/'.$r['img'])); ?>" alt="<?php echo e($r['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        <div class="absolute inset-0 bg-black/25 group-hover:bg-black/35 transition"></div>
                        <span class="absolute top-2.5 left-2.5 bg-black/60 text-white text-[10px] font-bold px-2 py-1 rounded-md"><?php echo e($r['duration']); ?></span>
                        <span class="absolute inset-0 flex items-center justify-center">
                            <span class="w-11 h-11 rounded-full border border-white/80 flex items-center justify-center text-white group-hover:scale-110 transition">
                                <svg class="w-4 h-4 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </span>
                    </div>
                    <h3 class="font-serif text-sm font-bold text-[#2C2520] leading-snug group-hover:text-[#D87C2E] transition-colors"><?php echo e($r['title']); ?></h3>
                    <div class="flex items-center gap-1.5 text-[10px] text-[#7E7367] font-semibold">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.1-7-11a7 7 0 1114 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <?php echo e($r['place']); ?>

                        <span>·</span>
                        <?php echo e($r['kind']); ?>

                    </div>
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ─── STREAMING ALBUMS ─── -->
    <section class="px-6 py-8">
        <div class="max-w-[1200px] mx-auto space-y-5">
            <div class="flex items-end justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-[#D87C2E]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3zM5 11v1a7 7 0 0014 0v-1h-2v1a5 5 0 01-10 0v-1H5zm6 10.93V22h2v-.07a8.02 8.02 0 006.93-6.93h-2.06A6 6 0 0111 21.93z"/></svg>
                        <span class="text-[11px] font-bold tracking-[0.2em] uppercase text-[#D87C2E]"><?php echo e($getSetting('albums_label', __('site.media_page.albums_label'))); ?></span>
                    </div>
                    <p class="text-xs text-[#7E7367] mt-1.5"><?php echo e($getSetting('albums_desc', __('site.media_page.albums_desc'))); ?></p>
                </div>
                <a href="#" class="flex items-center gap-1 text-xs font-bold text-[#2C2520] hover:text-[#D87C2E] transition flex-none">
                    <?php echo e(__('site.media_page.view_all')); ?>

                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('media.detail', ['type' => 'album', 'index' => $loop->index])); ?>" class="rounded-xl overflow-hidden p-5 flex flex-col justify-between bg-[linear-gradient(160deg,#2E2216,#17110B)] min-h-[168px] group hover:shadow-lg border border-transparent hover:border-[#D87C2E]/30 transition duration-300 block">
                    <span class="w-9 h-9 rounded-full border border-[#D87C2E]/40 flex items-center justify-center text-[#D87C2E] group-hover:border-[#D87C2E] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.5"/></svg>
                    </span>
                    <div class="space-y-2">
                        <div>
                            <h3 class="font-serif text-sm font-bold text-white leading-snug group-hover:text-[#D87C2E] transition-colors"><?php echo e($a['title']); ?></h3>
                            <p class="text-[10px] text-white/50 mt-0.5"><?php echo e($a['meta']); ?></p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-[#D87C2E] group-hover:text-[#E9A15C] transition">
                            <span class="w-5 h-5 rounded-full border border-[#D87C2E]/50 flex items-center justify-center">
                                <svg class="w-2.5 h-2.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                            <?php echo e(__('site.media_page.play_album')); ?>

                        </span>
                    </div>
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ─── NOW PLAYING ─── -->
    <section class="px-6 py-8">
        <div class="max-w-[1200px] mx-auto">
            <div class="bg-white rounded-2xl border border-[#2C2520]/[0.06] shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr_260px]">

                    <!-- Thumbnail + mini controls -->
                    <div class="p-5 space-y-4 border-b lg:border-b-0 lg:border-r border-[#2C2520]/[0.06]">
                        <div class="relative rounded-lg overflow-hidden aspect-[4/3]">
                            <img src="<?php echo e($getSetting('media_hero_image', asset('images/herosection.png'))); ?>" alt="The Art of Inner Peace" class="w-full h-full object-cover" />
                            <a href="<?php echo e(route('media.detail', ['type' => 'retreat', 'index' => 0])); ?>" class="absolute inset-0 flex items-center justify-center bg-black/20 hover:bg-black/35 transition group">
                                <span class="w-12 h-12 rounded-full bg-white/95 flex items-center justify-center text-[#D87C2E] group-hover:scale-110 transition shadow-lg">
                                    <svg class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </a>
                            <span class="absolute bottom-2 right-2 bg-black/60 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">12:34 / 46:00</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="<?php echo e(route('media.detail', ['type' => 'retreat', 'index' => 0])); ?>" class="w-8 h-8 rounded-full bg-[#D87C2E] text-white flex items-center justify-center flex-none hover:bg-[#C36720] transition">
                                <svg class="w-3.5 h-3.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </a>
                            <svg class="w-3.5 h-3.5 text-[#7E7367] flex-none" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                            <input type="range" min="0" max="100" value="27" class="flex-grow accent-[#D87C2E] h-1" />
                            <span class="text-[9px] text-[#7E7367] font-semibold flex-none">12:34 / 46:00</span>
                        </div>
                    </div>

                    <!-- Title + progress -->
                    <div class="p-6 space-y-4 border-b lg:border-b-0 lg:border-r border-[#2C2520]/[0.06]">
                        <div>
                            <h3 class="font-serif text-2xl font-bold text-[#2C2520]"><?php echo e($getSetting('retreat_0_title', __('site.media_page.retreats.0.title'))); ?></h3>
                            <p class="text-xs text-[#7E7367] mt-1"><?php echo e($getSetting('retreat_0_place', __('site.media_page.retreats.0.place'))); ?>, <?php echo e($getSetting('retreat_0_kind', __('site.media_page.retreats.0.kind'))); ?> · 46 min</p>
                        </div>

                        <div class="flex items-end gap-[3px] h-10">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i < 46; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <span class="w-[3px] rounded-full <?php echo e($i < 13 ? 'bg-[#D87C2E]' : 'bg-[#2C2520]/10'); ?>" style="height: <?php echo e([40,60,30,80,50,65,35,90,45,55,70,40,60][$i % 13]); ?>%"></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        <div class="flex items-center justify-between text-[10px] text-[#7E7367] font-semibold">
                            <span>12:34</span>
                            <span>46:00</span>
                        </div>

                        <a href="<?php echo e(route('media.detail', ['type' => 'retreat', 'index' => 0])); ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#D87C2E] hover:text-[#C36720] transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Watch Teaching
                        </a>
                    </div>

                    <!-- Tracks -->
                    <div class="p-6 space-y-4">
                        <div class="inline-flex bg-[#F3EEE4] rounded-full p-1 text-[11px] font-bold">
                            <button @click="playerTab = 'audio'" :class="playerTab === 'audio' ? 'bg-[#D87C2E] text-white' : 'text-[#5C5248]'" class="px-4 py-1.5 rounded-full transition"><?php echo e(__('site.media_page.audio_tab')); ?></button>
                            <button @click="playerTab = 'video'" :class="playerTab === 'video' ? 'bg-[#D87C2E] text-white' : 'text-[#5C5248]'" class="px-4 py-1.5 rounded-full transition"><?php echo e(__('site.media_page.video_tab')); ?></button>
                        </div>

                        <div>
                            <h4 class="text-[10px] font-bold tracking-[0.15em] uppercase text-[#7E7367] mb-2"><?php echo e(__('site.media_page.tracks_label')); ?></h4>
                            <ul class="space-y-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tracks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="flex items-center gap-2.5 text-xs py-1 hover:text-[#D87C2E] cursor-pointer transition <?php echo e($t['n'] === 1 ? 'text-[#D87C2E] font-bold' : 'text-[#5C5248]'); ?>">
                                    <span class="w-4 text-[10px] font-semibold flex-none"><?php echo e($t['n']); ?>.</span>
                                    <span class="flex-grow truncate"><?php echo e($t['title']); ?></span>
                                    <span class="text-[10px] font-semibold text-[#7E7367] flex-none"><?php echo e($t['duration']); ?></span>
                                </li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── QUOTE BANNER ─── -->
    <section class="relative bg-black py-16 sm:py-24 px-6 overflow-hidden mt-8">
        <img src="<?php echo e(asset('images/banner.png')); ?>" alt="Prayer Flags" class="absolute inset-0 w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black/70"></div>
        <div class="relative z-10 max-w-4xl mx-auto text-center space-y-5">
            <p style="font-family: 'Cormorant Garamond', serif; font-size: clamp(26px, 3.5vw, 44px); font-weight: 500; font-style: italic; color: #ffffff; line-height: 1.35; max-width: 880px; margin: 0 auto 16px;">
                &ldquo;<?php echo $getSetting('quote_text', __('site.media_page.quote_text')); ?>&rdquo;
            </p>
            <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 600; letter-spacing: 0.2em; color: rgba(255,255,255,0.9); text-transform: uppercase;">&mdash; <?php echo e($getSetting('quote_author', __('site.media_page.quote_author'))); ?></p>
        </div>
    </section>

</div><?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/media.blade.php ENDPATH**/ ?>