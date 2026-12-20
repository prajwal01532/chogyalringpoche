<?php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.contact_page.{$key}";
        if (App::getLocale() === 'zh' && Lang::has($transKey)) {
            return __($transKey);
        }
        return $settings[$key] ?? $default;
    };
?>
<div>
<div class="bg-[#FAF8F5] min-h-screen text-[#2C2520] font-['Inter',sans-serif] pb-0">

    <!-- ─── HERO SECTION ─── -->
    <section class="relative bg-[#FAF8F5] overflow-hidden">

        <div class="max-w-[1280px] mx-auto grid lg:grid-cols-2 items-stretch">
            <!-- Left: Text -->
            <div class="relative z-10 px-4 sm:px-6 lg:pl-16 lg:pr-12 pt-4 pb-8 lg:pt-10 lg:pb-28 flex flex-col justify-center space-y-3 sm:space-y-5">
                <h1 class="font-['Cormorant_Garamond',serif] text-3xl sm:text-6xl font-light text-[#2C2520] leading-[1.05]">
                    <?php echo e($getSetting('hero_title', __('site.contact_page.hero_title'))); ?> <span class="italic text-[#D87C2E] font-normal"><?php echo e($getSetting('hero_title_italic', __('site.contact_page.hero_title_italic'))); ?></span>.
                </h1>

                <div class="h-[1.5px] w-24 sm:w-32 bg-gradient-to-r from-[#D87C2E] to-transparent"></div>

                <p class="text-xs sm:text-base text-[#5C5248] leading-relaxed max-w-md">
                    <?php echo e($getSetting('hero_desc', __('site.contact_page.hero_desc'))); ?>

                </p>

                <blockquote class="space-y-0.5 pt-1 sm:pt-2">
                    <p class="font-['Cormorant_Garamond',serif] italic text-base sm:text-lg text-[#2C2520]">"<?php echo e($getSetting('hero_quote', __('site.contact_page.hero_quote'))); ?>"</p>
                    <p class="text-[11px] sm:text-xs text-[#7E7367] font-semibold">— <?php echo e($getSetting('hero_quote_author', __('site.contact_page.hero_quote_author'))); ?></p>
                </blockquote>
            </div>

            <!-- Right: Photo, bleeds off edge and overlaps into next section -->
            <div class="relative h-[240px] sm:h-[360px] lg:h-auto lg:absolute lg:right-0 lg:top-0 lg:bottom-[-96px] lg:w-1/2 z-0">
                <img src="<?php echo e($getSetting('contact_hero_image', asset('images/chogyal-rinpoche-compassion.png'))); ?>" alt="Chogyal Rinpoche"
                     class="w-full h-full object-cover" />
            </div>
        </div>
    </section>

    <!-- ─── MESSAGE + HUBS CARD (overlaps hero) ─── -->
    <section class="relative z-10 px-4 sm:px-6 -mt-4 lg:-mt-12">
        <div class="max-w-[1200px] mx-auto bg-white rounded-2xl shadow-xl border border-[#2C2520]/[0.06] p-4 sm:p-8 lg:p-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-16">

                <!-- Left: Form -->
                <div class="lg:col-span-7 space-y-4 sm:space-y-6">
                    <div class="space-y-1 sm:space-y-2 mb-1 sm:mb-2">
                        <span class="text-[9px] sm:text-[10px] font-bold text-[#D87C2E] tracking-widest uppercase"><?php echo e($getSetting('form_badge', __('site.contact_page.form_badge'))); ?></span>
                        <h2 class="font-['Cormorant_Garamond',serif] text-2xl sm:text-3xl font-bold text-[#2C2520]"><?php echo e($getSetting('form_heading', __('site.contact_page.form_heading'))); ?></h2>
                        <p class="text-xs sm:text-sm text-[#7E7367]"><?php echo e($getSetting('form_desc', __('site.contact_page.form_desc'))); ?></p>
                    </div>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('contact-form', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2063123466-0', $__key);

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
                </div>

                <!-- Right: Contact Hubs -->
                <div class="lg:col-span-5 space-y-3 sm:space-y-4">
                    <h3 class="text-xs font-bold text-[#2C2520] tracking-wider uppercase mb-2 sm:mb-4"><?php echo e($getSetting('hubs_title', __('site.contact_page.hubs_title'))); ?></h3>

                    <div class="space-y-2.5 sm:space-y-4">
                        <!-- Hub 1 -->
                        <div class="flex items-start gap-3 sm:gap-4 bg-[#FDFBF7] p-3.5 sm:p-5 rounded-xl border border-[#2C2520]/[0.06]">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 shrink-0 rounded-full bg-[#D87C2E]/10 flex items-center justify-center mt-0.5">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c1.5 2 1.5 5 0 7-1.5-2-1.5-5 0-7zM12 3c-1.5 2-4.5 2.5-6 1.5.5 2 3 3.5 6 2M12 3c1.5 2 4.5 2.5 6 1.5-.5 2-3 3.5-6 2M12 10v11"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xs sm:text-sm font-bold text-[#2C2520]"><?php echo e($getSetting('hub_1_title', __('site.contact_page.hubs.1.title'))); ?></h4>
                                <p class="text-[11px] sm:text-xs text-[#7E7367] leading-relaxed mt-0.5 sm:mt-1"><?php echo e($getSetting('hub_1_desc', __('site.contact_page.hubs.1.desc'))); ?></p>
                                <a href="mailto:<?php echo e($getSetting('hub_1_email', 'info@chogyalrinpoche.org')); ?>" class="text-[11px] sm:text-xs text-[#D87C2E] hover:underline mt-0.5 sm:mt-1 block"><?php echo e($getSetting('hub_1_email', 'info@chogyalrinpoche.org')); ?></a>
                            </div>
                        </div>

                        <!-- Hub 2 -->
                        <div class="flex items-start gap-3 sm:gap-4 bg-[#FDFBF7] p-3.5 sm:p-5 rounded-xl border border-[#2C2520]/[0.06]">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 shrink-0 rounded-full bg-[#D87C2E]/10 flex items-center justify-center mt-0.5">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.5-9.5-9C.5 8 2 4.5 5.5 4c2-.3 3.7.7 4.5 2 .8-1.3 2.5-2.3 4.5-2 3.5.5 5 4 3 8-2.5 4.5-9.5 9-9.5 9z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xs sm:text-sm font-bold text-[#2C2520]"><?php echo e($getSetting('hub_2_title', __('site.contact_page.hubs.2.title'))); ?></h4>
                                <p class="text-[11px] sm:text-xs text-[#7E7367] leading-relaxed mt-0.5 sm:mt-1"><?php echo e($getSetting('hub_2_desc', __('site.contact_page.hubs.2.desc'))); ?></p>
                                <a href="mailto:<?php echo e($getSetting('hub_2_email', 'office@biainstitute.org')); ?>" class="text-[11px] sm:text-xs text-[#D87C2E] hover:underline mt-0.5 sm:mt-1 block"><?php echo e($getSetting('hub_2_email', 'office@biainstitute.org')); ?></a>
                            </div>
                        </div>

                        <!-- Hub 3 -->
                        <div class="flex items-start gap-3 sm:gap-4 bg-[#FDFBF7] p-3.5 sm:p-5 rounded-xl border border-[#2C2520]/[0.06]">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 shrink-0 rounded-full bg-[#D87C2E]/10 flex items-center justify-center mt-0.5">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <rect x="3" y="7" width="18" height="13" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7l1.5-2.5h5L16 7"/>
                                    <circle cx="12" cy="13.5" r="3.2"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xs sm:text-sm font-bold text-[#2C2520]"><?php echo e($getSetting('hub_3_title', __('site.contact_page.hubs.3.title'))); ?></h4>
                                <p class="text-[11px] sm:text-xs text-[#7E7367] leading-relaxed mt-0.5 sm:mt-1"><?php echo e($getSetting('hub_3_desc', __('site.contact_page.hubs.3.desc'))); ?></p>
                                <a href="mailto:<?php echo e($getSetting('hub_3_email', 'media@chogyalrinpoche.org')); ?>" class="text-[11px] sm:text-xs text-[#D87C2E] hover:underline mt-0.5 sm:mt-1 block"><?php echo e($getSetting('hub_3_email', 'media@chogyalrinpoche.org')); ?></a>
                            </div>
                        </div>

                        <!-- Hub 4 -->
                        <div class="flex items-start gap-3 sm:gap-4 bg-[#FDFBF7] p-3.5 sm:p-5 rounded-xl border border-[#2C2520]/[0.06]">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 shrink-0 rounded-full bg-[#D87C2E]/10 flex items-center justify-center mt-0.5">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-7 9 7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v9a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1v-9"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xs sm:text-sm font-bold text-[#2C2520]"><?php echo e($getSetting('hub_4_title', __('site.contact_page.hubs.4.title'))); ?></h4>
                                <p class="text-[11px] sm:text-xs text-[#7E7367] leading-relaxed mt-0.5 sm:mt-1"><?php echo e($getSetting('hub_4_desc', __('site.contact_page.hubs.4.desc'))); ?></p>
                                <a href="mailto:<?php echo e($getSetting('hub_4_email', 'sertshang@biainstitute.org')); ?>" class="text-[11px] sm:text-xs text-[#D87C2E] hover:underline mt-0.5 sm:mt-1 block"><?php echo e($getSetting('hub_4_email', 'sertshang@biainstitute.org')); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── MINDFUL NOTE ─── -->
    <section class="px-4 sm:px-6 mt-4 sm:mt-8">
        <div class="max-w-[1200px] mx-auto relative bg-[#FAF3E7] rounded-xl border border-[#D87C2E]/[0.15] py-3 px-3.5 sm:py-5 sm:px-6 flex items-center justify-between gap-4 sm:gap-6 overflow-hidden">
            <div class="flex items-start gap-3 sm:gap-4 relative z-10 w-full">
                <div class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-full bg-[#D87C2E]/10 flex items-center justify-center mt-0.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.73 21a2 2 0 01-3.46 0"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <span class="text-[10px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase block mb-0.5 sm:mb-1"><?php echo e($getSetting('note_badge', __('site.contact_page.note_badge'))); ?></span>
                    <p class="text-[11px] sm:text-xs text-[#5C5248] leading-relaxed w-full">
                        <?php echo e($getSetting('note_text', __('site.contact_page.note_text'))); ?>

                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── OUR GLOBAL BASES ─── -->
    <section class="py-8 sm:py-20 mt-4 sm:mt-8 bg-white border-t border-[#2C2520]/[0.08] px-4 sm:px-6">
        <div class="max-w-[1200px] mx-auto space-y-6 sm:space-y-12">
            <div class="text-center space-y-2 sm:space-y-3">
                <span class="text-[10px] sm:text-xs font-semibold tracking-[0.25em] text-[#D87C2E] uppercase"><?php echo e($getSetting('bases_badge', __('site.contact_page.bases_badge'))); ?></span>
                <h2 class="font-['Cormorant_Garamond',serif] text-2xl sm:text-5xl font-light text-[#2C2520]"><?php echo e($getSetting('bases_title', __('site.contact_page.bases_title'))); ?></h2>
                <div class="h-[1.5px] w-24 sm:w-32 bg-gradient-to-r from-[#D87C2E] to-transparent mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-8">
                <!-- Base 1 -->
                <div class="bg-white border border-[#2C2520]/[0.08] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group">
                    <div class="h-36 sm:h-48 overflow-hidden bg-[#2C2520]/[0.08] relative">
                        <img src="<?php echo e($getSetting('base_1_image', asset('images/projects/bia_institute.png'))); ?>" alt="Kathmandu Base" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                    </div>
                    <div class="p-3.5 sm:p-6 space-y-1">
                        <p class="font-['Cormorant_Garamond',serif] italic text-xl sm:text-2xl text-[#2C2520]"><?php echo e($getSetting('base_1_country', __('site.contact_page.bases.1.country'))); ?></p>
                        <h3 class="text-sm sm:text-base font-bold text-[#2C2520]"><?php echo e($getSetting('base_1_city', __('site.contact_page.bases.1.city'))); ?></h3>
                        <p class="text-[11px] sm:text-xs text-[#5C5248] leading-relaxed pt-0.5 sm:pt-1">
                            <?php echo $getSetting('base_1_address', __('site.contact_page.bases.1.address')); ?>

                        </p>
                    </div>
                </div>

                <!-- Base 2 -->
                <div class="bg-white border border-[#2C2520]/[0.08] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group">
                    <div class="h-36 sm:h-48 overflow-hidden bg-[#2C2520]/[0.08] relative">
                        <img src="<?php echo e($getSetting('base_2_image', asset('images/philosophy-practice.png'))); ?>" alt="Zurich Base" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                    </div>
                    <div class="p-3.5 sm:p-6 space-y-1">
                        <p class="font-['Cormorant_Garamond',serif] italic text-xl sm:text-2xl text-[#2C2520]"><?php echo e($getSetting('base_2_country', __('site.contact_page.bases.2.country'))); ?></p>
                        <h3 class="text-sm sm:text-base font-bold text-[#2C2520]"><?php echo e($getSetting('base_2_city', __('site.contact_page.bases.2.city'))); ?></h3>
                        <p class="text-[11px] sm:text-xs text-[#5C5248] leading-relaxed pt-0.5 sm:pt-1">
                            <?php echo $getSetting('base_2_address', __('site.contact_page.bases.2.address')); ?>

                        </p>
                    </div>
                </div>

                <!-- Base 3 -->
                <div class="bg-white border border-[#2C2520]/[0.08] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group">
                    <div class="h-36 sm:h-48 overflow-hidden bg-[#2C2520]/[0.08] relative">
                        <img src="<?php echo e($getSetting('base_3_image', asset('images/meditation-practice-2.png'))); ?>" alt="Kalimpong Base" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                    </div>
                    <div class="p-3.5 sm:p-6 space-y-1">
                        <p class="font-['Cormorant_Garamond',serif] italic text-xl sm:text-2xl text-[#2C2520]"><?php echo e($getSetting('base_3_country', __('site.contact_page.bases.3.country'))); ?></p>
                        <h3 class="text-sm sm:text-base font-bold text-[#2C2520]"><?php echo e($getSetting('base_3_city', __('site.contact_page.bases.3.city'))); ?></h3>
                        <p class="text-[11px] sm:text-xs text-[#5C5248] leading-relaxed pt-0.5 sm:pt-1">
                            <?php echo $getSetting('base_3_address', __('site.contact_page.bases.3.address')); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
</div><?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/contact.blade.php ENDPATH**/ ?>