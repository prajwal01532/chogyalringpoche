<?php
    $getSetting = function($key, $default = null) use ($settings) {
        $cleanKey = str_starts_with($key, 'about_') ? substr($key, 6) : $key;
        $transKey = "site.about.{$cleanKey}";
        if (App::getLocale() !== 'en') {
            if (Lang::has($transKey)) {
                return __($transKey);
            }
            $value = $settings[$key] ?? $default;
            if (is_string($value) && !empty(trim($value)) && !filter_var($value, FILTER_VALIDATE_URL) && !preg_match('/\.(jpg|jpeg|png|gif|webp|svg|pdf)$/i', $value)) {
                return \App\Helpers\TranslationHelper::translate($value, App::getLocale());
            }
            return $value;
        }
        return $settings[$key] ?? $default;
    };
?>
<div>
<div class="bg-[#FDFBF7] min-h-screen text-[#2C2520] font-['Inter',sans-serif] overflow-x-hidden">

    <!-- ─── HERO SECTION ─── -->
    <section class="relative bg-[#FDFBF7] pt-3 sm:pt-10 lg:pt-12 pb-3 sm:pb-6 lg:pb-8 px-4 sm:px-6 overflow-hidden">

        <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-16 items-center relative">
            <!-- Left Info Pane -->
            <div class="lg:col-span-6 space-y-2 sm:space-y-5">
                <span class="text-[10px] sm:text-xs font-semibold tracking-[0.18em] text-[#D87C2E] uppercase"><?php echo e($getSetting('about_subtitle', __('site.about.subtitle'))); ?></span>
                <h1 class="font-['Cormorant_Garamond',serif] text-[28px] xs:text-[32px] sm:text-7xl font-medium leading-[1.1] text-[#2C2520]">
                    <?php echo preg_replace('/<br\s*\/?>/i', '<br class="hidden sm:inline" />', $getSetting('about_name', __('site.about.name'))); ?>

                </h1>
                <p class="font-['Cormorant_Garamond',serif] italic text-lg sm:text-3xl text-[#D87C2E] font-medium">
                    <?php echo e($getSetting('about_titles', __('site.about.titles'))); ?>

                </p>
                <div class="h-[1.5px] bg-[#D87C2E] w-12 sm:w-16 my-1 sm:my-0"></div>
                <p class="text-base text-[#5C5248] leading-relaxed max-w-md">
                    <?php echo e($getSetting('about_birth_info', __('site.about.birth_info'))); ?>

                </p>
            </div>

            <!-- Right Image Pane -->
            <div class="lg:col-span-6 relative flex justify-center lg:justify-end">
                <div class="w-full max-w-[420px] h-[280px] sm:h-[460px] rounded-2xl sm:rounded-[2.5rem] overflow-hidden shadow-xl sm:shadow-2xl">
                    <img src="<?php echo e($getSetting('about_bio_image', asset('images/chogyal-rinpoche-compassion.png'))); ?>" alt="<?php echo e($getSetting('about_bio_quote_author', __('site.about.bio_quote_author'))); ?>" class="w-full h-full object-cover" />
                </div>
            </div>
        </div>
    </section>

    <!-- ─── BIOGRAPHY INTRO ─── -->
    <section id="biography" class="pt-4 sm:pt-6 lg:pt-8 pb-8 sm:pb-12 lg:pb-14 px-6 max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <!-- Biography Body -->
        <div class="lg:col-span-8 space-y-5 text-[#5C5248] text-base leading-relaxed">
            <p class="first-letter:font-['Cormorant_Garamond',serif] first-letter:float-left first-letter:text-[4.8rem] first-letter:leading-[0.8] first-letter:pt-[6px] first-letter:pr-[12px] first-letter:font-bold first-letter:text-[#D87C2E]">
                <?php echo e($getSetting('about_bio_p1', __('site.about.bio_p1'))); ?>

            </p>
            <p>
                <?php echo e($getSetting('about_bio_p2', __('site.about.bio_p2'))); ?>

            </p>
        </div>

        <!-- Quote -->
        <div class="lg:col-span-4 border-l-2 border-[#D87C2E] pl-6 space-y-3 lg:pt-2">
            <blockquote class="font-['Cormorant_Garamond',serif] text-2xl sm:text-3xl italic text-[#2C2520] font-light leading-snug">
                &ldquo;<?php echo e($getSetting('about_bio_quote', __('site.about.bio_quote'))); ?>&rdquo;
            </blockquote>
            <p class="text-xs font-bold tracking-widest text-[#D87C2E] uppercase">&mdash; <?php echo e($getSetting('about_bio_quote_author', __('site.about.bio_quote_author'))); ?></p>
        </div>
    </section>

    <!-- ─── MONASTIC TRAINING & EDUCATION ─── -->
    <section class="py-8 sm:py-12 lg:py-14 bg-[#FAF8F5] border-t border-b border-[#2C2520]/[0.08] px-6">
        <div class="max-w-[1200px] mx-auto space-y-10">
            <div class="text-center space-y-3">
                <span class="text-xs font-semibold tracking-[0.25em] text-[#D87C2E] uppercase font-['Inter',sans-serif]"><?php echo e($getSetting('about_monastic_heading', __('site.about.monastic_heading'))); ?></span>
                <div class="h-[1.5px] bg-[#D87C2E] w-16 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                    <div class="aspect-[4/3]">
                        <img src="<?php echo e($getSetting('about_monastic_c1_image', asset('images/projects/nepal_buddhist_association.png'))); ?>" alt="<?php echo e($getSetting('about_monastic_c1_title', __('site.about.monastic_c1_title'))); ?>" class="w-full h-full object-cover" />
                    </div>
                    <div class="p-6 space-y-2">
                        <svg class="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2l3 4H9l3-4z"/><path d="M6 9h12v2H6z"/><path d="M7 11v9M11 11v9M13 11v9M17 11v9"/><path d="M4 20h16"/></svg>
                        <h3 class="font-['Cormorant_Garamond',serif] text-xl font-bold text-[#2C2520]"><?php echo e($getSetting('about_monastic_c1_title', __('site.about.monastic_c1_title'))); ?></h3>
                        <p class="text-sm text-[#5C5248] leading-relaxed">
                            <?php echo e($getSetting('about_monastic_c1_desc', __('site.about.monastic_c1_desc'))); ?>

                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                    <div class="aspect-[4/3]">
                        <img src="<?php echo e($getSetting('about_monastic_c2_image', asset('images/projects/nepal_buddhist_nunnery.png'))); ?>" alt="<?php echo e($getSetting('about_monastic_c2_title', __('site.about.monastic_c2_title'))); ?>" class="w-full h-full object-cover" />
                    </div>
                    <div class="p-6 space-y-2">
                        <svg class="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 5c3-1.5 6-1.5 9 0v14c-3-1.5-6-1.5-9 0V5z"/><path d="M22 5c-3-1.5-6-1.5-9 0v14c3-1.5 6-1.5 9 0V5z"/></svg>
                        <h3 class="font-['Cormorant_Garamond',serif] text-xl font-bold text-[#2C2520]"><?php echo e($getSetting('about_monastic_c2_title', __('site.about.monastic_c2_title'))); ?></h3>
                        <p class="text-sm text-[#5C5248] leading-relaxed">
                            <?php echo e($getSetting('about_monastic_c2_desc', __('site.about.monastic_c2_desc'))); ?>

                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                    <div class="aspect-[4/3]">
                        <img src="<?php echo e($getSetting('about_monastic_c3_image', asset('images/projects/repa_retreat.png'))); ?>" alt="<?php echo e($getSetting('about_monastic_c3_title', __('site.about.monastic_c3_title'))); ?>" class="w-full h-full object-cover" />
                    </div>
                    <div class="p-6 space-y-2">
                        <svg class="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 20l6-10 4 6 3-4 5 8H3z"/></svg>
                        <h3 class="font-['Cormorant_Garamond',serif] text-xl font-bold text-[#2C2520]"><?php echo e($getSetting('about_monastic_c3_title', __('site.about.monastic_c3_title'))); ?></h3>
                        <p class="text-sm text-[#5C5248] leading-relaxed">
                            <?php echo e($getSetting('about_monastic_c3_desc', __('site.about.monastic_c3_desc'))); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── MERGING EAST & WEST ─── -->
    <section class="py-8 sm:py-12 lg:py-14 px-6 max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
        <!-- Image Left -->
        <div class="lg:col-span-6 relative">
            <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-xl">
                <img src="<?php echo e($getSetting('about_east_west_image', asset('images/first.png'))); ?>" alt="<?php echo e($getSetting('about_bio_quote_author', __('site.about.bio_quote_author'))); ?>" class="w-full h-full object-cover" />
            </div>
        </div>

        <!-- Text Right -->
        <div class="lg:col-span-6 space-y-4">
            <span class="text-xs font-semibold tracking-[0.2em] text-[#D87C2E] uppercase font-['Inter',sans-serif]"><?php echo e($getSetting('about_east_west_title', __('site.about.east_west_title'))); ?></span>
            <p class="text-base text-[#5C5248] leading-relaxed">
                <?php echo e($getSetting('about_east_west_desc', __('site.about.east_west_desc'))); ?>

            </p>
            <a href="/blogs" class="inline-block font-semibold text-[#D87C2E] hover:text-[#C36720] transition text-sm tracking-wide underline underline-offset-4">
                <?php echo e($getSetting('about_east_west_link', __('site.about.east_west_link'))); ?>

            </a>
        </div>
    </section>

    <!-- ─── HUMANITARIAN WORK ─── -->
    <section id="our-story" class="py-8 sm:py-12 lg:py-14 bg-[#FAF8F5] border-t border-b border-[#2C2520]/[0.08] px-6">
        <div class="max-w-[1200px] mx-auto space-y-10">
            <div class="text-center space-y-3">
                <span class="text-xs font-semibold tracking-[0.25em] text-[#D87C2E] uppercase font-['Inter',sans-serif]"><?php echo e($getSetting('about_humanitarian_heading', __('site.about.humanitarian_heading'))); ?></span>
                <div class="h-[1.5px] bg-[#D87C2E] w-16 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- BIA Foundation (tall card) -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm flex flex-col group">
                    <a href="<?php echo e(route('project.detail', 'bia-institute')); ?>" class="aspect-[4/3] block overflow-hidden">
                        <img src="<?php echo e($getSetting('about_bia_image', asset('images/bia.jpg'))); ?>" alt="<?php echo e($getSetting('about_bia_title', __('site.about.bia_title'))); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                    </a>
                    <div class="p-6 space-y-2 flex flex-col flex-1">
                        <svg class="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21c-4-2.5-7-5.5-7-9a5 5 0 0 1 7-4.6A5 5 0 0 1 19 12c0 3.5-3 6.5-7 9z"/></svg>
                        <h3 class="font-['Cormorant_Garamond',serif] text-lg font-bold text-[#2C2520] leading-snug">
                            <a href="<?php echo e(route('project.detail', 'bia-institute')); ?>" class="hover:text-[#D87C2E] transition-colors">
                                <?php echo e($getSetting('about_bia_title', __('site.about.bia_title'))); ?>

                            </a>
                            <span class="block font-['Inter',sans-serif] font-normal text-sm text-[#7E7367]"><?php echo e($getSetting('about_bia_subtitle', __('site.about.bia_subtitle'))); ?></span>
                        </h3>
                        <p class="text-sm text-[#5C5248] leading-relaxed flex-1">
                            <?php echo e($getSetting('about_bia_desc', __('site.about.bia_desc'))); ?>

                        </p>
                        <a href="<?php echo e(route('project.detail', 'bia-institute')); ?>" class="text-xs font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1.5 transition pt-2">
                            <?php echo e(__('site.common.learn_more')); ?> <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Sertshang Orphanage Home (tall card) -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm flex flex-col group">
                    <a href="<?php echo e(route('project.detail', 'sertshang-home')); ?>" class="aspect-[4/3] block overflow-hidden">
                        <img src="<?php echo e($getSetting('about_orphanage_image', asset('images/sertshang.jpg'))); ?>" alt="<?php echo e($getSetting('about_orphanage_title', __('site.about.orphanage_title'))); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                    </a>
                    <div class="p-6 space-y-2 flex flex-col flex-1">
                        <svg class="w-6 h-6 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="9" cy="7" r="3"/><circle cx="17" cy="8" r="2.5"/><path d="M2 21c0-4 3-6 7-6s7 2 7 6"/><path d="M15 15.5c2.8.3 5 2.1 5 5.5"/></svg>
                        <h3 class="font-['Cormorant_Garamond',serif] text-lg font-bold text-[#2C2520] leading-snug">
                            <a href="<?php echo e(route('project.detail', 'sertshang-home')); ?>" class="hover:text-[#D87C2E] transition-colors">
                                <?php echo e($getSetting('about_orphanage_title', __('site.about.orphanage_title'))); ?>

                            </a>
                        </h3>
                        <p class="text-sm text-[#5C5248] leading-relaxed flex-1">
                            <?php echo e($getSetting('about_orphanage_desc', __('site.about.orphanage_desc'))); ?>

                        </p>
                        <a href="<?php echo e(route('project.detail', 'sertshang-home')); ?>" class="text-xs font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1.5 transition pt-2">
                            <?php echo e(__('site.common.learn_more')); ?> <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Stacked small cards: Music Academy + Yushu -->
                <div class="flex flex-col gap-6">
                    <!-- Music Academy (Bodhisattva School) -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-sm flex flex-1 group">
                        <a href="<?php echo e(route('project.detail', 'bodhisattva-school')); ?>" class="w-2/5 shrink-0 block overflow-hidden">
                            <img src="<?php echo e($getSetting('about_music_image', asset('images/bodhisattva.jpg'))); ?>" alt="<?php echo e($getSetting('about_music_title', __('site.about.music_title'))); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        </a>
                        <div class="w-3/5 p-5 space-y-1.5">
                            <svg class="w-5 h-5 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                            <h3 class="font-['Cormorant_Garamond',serif] text-base font-bold text-[#2C2520] leading-snug">
                                <a href="<?php echo e(route('project.detail', 'bodhisattva-school')); ?>" class="hover:text-[#D87C2E] transition-colors">
                                    <?php echo e($getSetting('about_music_title', __('site.about.music_title'))); ?>

                                </a>
                            </h3>
                            <p class="text-xs text-[#5C5248] leading-relaxed">
                                <?php echo e($getSetting('about_music_desc', __('site.about.music_desc'))); ?>

                            </p>
                            <a href="<?php echo e(route('project.detail', 'bodhisattva-school')); ?>" class="text-[11px] font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1 transition pt-1">
                                <?php echo e(__('site.common.learn_more')); ?> <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Yushu Medical Institute (Rural Education Support) -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-sm flex flex-1 group">
                        <a href="<?php echo e(route('project.detail', 'rural-education-support')); ?>" class="w-2/5 shrink-0 block overflow-hidden">
                            <img src="<?php echo e($getSetting('about_yushu_image', asset('images/rural.jpg'))); ?>" alt="<?php echo e($getSetting('about_yushu_title', __('site.about.yushu_title'))); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        </a>
                        <div class="w-3/5 p-5 space-y-1.5">
                            <svg class="w-5 h-5 text-[#D87C2E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6.5 5.5 5.5 0 0 1 21.5 12c-2.5 4.5-9.5 9-9.5 9z"/><path d="M9 12h6M12 9v6"/></svg>
                            <h3 class="font-['Cormorant_Garamond',serif] text-base font-bold text-[#2C2520] leading-snug">
                                <a href="<?php echo e(route('project.detail', 'rural-education-support')); ?>" class="hover:text-[#D87C2E] transition-colors">
                                    <?php echo e($getSetting('about_yushu_title', __('site.about.yushu_title'))); ?>

                                </a>
                            </h3>
                            <p class="text-xs text-[#5C5248] leading-relaxed">
                                <?php echo e($getSetting('about_yushu_desc', __('site.about.yushu_desc'))); ?>

                            </p>
                            <a href="<?php echo e(route('project.detail', 'rural-education-support')); ?>" class="text-[11px] font-bold text-[#D87C2E] hover:text-[#C36720] inline-flex items-center gap-1 transition pt-1">
                                <?php echo e(__('site.common.learn_more')); ?> <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── QUOTE BANNER ─── -->
    <section class="relative bg-black py-16 sm:py-24 px-6 overflow-hidden">
        <img src="<?php echo e(asset('images/banner.png')); ?>" alt="Prayer Flags" class="absolute inset-0 w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black/70"></div>
        <div class="relative z-10 max-w-4xl mx-auto text-center space-y-5">
            <p style="font-family: 'Cormorant Garamond', serif; font-size: clamp(26px, 3.5vw, 44px); font-weight: 500; font-style: italic; color: #ffffff; line-height: 1.35; max-width: 880px; margin: 0 auto 16px;">
                &ldquo;<?php echo e($getSetting('about_banner_quote', __('site.about.banner_quote'))); ?>&rdquo;
            </p>
            <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 600; letter-spacing: 0.2em; color: rgba(255,255,255,0.9); text-transform: uppercase;">&mdash; <?php echo e($getSetting('about_banner_quote_author', __('site.about.banner_quote_author'))); ?></p>
        </div>
    </section>

</div>
</div><?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/about.blade.php ENDPATH**/ ?>