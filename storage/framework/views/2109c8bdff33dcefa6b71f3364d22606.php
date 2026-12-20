<?php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.corporate_page.{$key}";
        if (App::getLocale() === 'zh' && Lang::has($transKey)) {
            return __($transKey);
        }
        return $settings[$key] ?? $default;
    };
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $getSetting('hero_title', __('site.corporate_page.hero_title')),'description' => $getSetting('hero_desc', __('site.corporate_page.hero_desc'))]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($getSetting('hero_title', __('site.corporate_page.hero_title'))),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($getSetting('hero_desc', __('site.corporate_page.hero_desc')))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<style>
.corporate-hero { background: linear-gradient(135deg, #F8F2EA 0%, #EDE3D5 50%, #F0E8D8 100%); }
.section-label { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: #D87C2E; text-transform: uppercase; }
.section-heading { font-family: 'Cormorant Garamond', serif; font-weight: 300; color: #2C2520; line-height: 1.15; }
.body-text { font-family: 'Inter', sans-serif; font-weight: 400; color: #5B524A; line-height: 1.75; }
.orange-divider { width: 60px; height: 2px; background: linear-gradient(to right, #D87C2E, rgba(216,124,46,0.2)); }
.social-link-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}
</style>

<!-- ─── HERO BANNER ─── -->
<section class="corporate-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 text-center relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"></div>
    <div class="relative z-10 max-w-3xl mx-auto">
        <p class="section-label mb-2"><?php echo e($getSetting('hero_label', __('site.corporate_page.hero_label'))); ?></p>
        <h1 class="section-heading text-4xl sm:text-6xl mb-3"><?php echo e($getSetting('hero_title', __('site.corporate_page.hero_title'))); ?> <span style="font-style:italic;color:#D87C2E;"><?php echo e($getSetting('hero_title_italic', __('site.corporate_page.hero_title_italic'))); ?></span></h1>
        <div class="orange-divider mx-auto mb-4"></div>
        <p class="body-text text-base sm:text-lg max-w-2xl mx-auto"><?php echo e($getSetting('hero_desc', __('site.corporate_page.hero_desc'))); ?></p>
    </div>
</section>

<!-- ─── INTRO & PATHWAYS ─── -->
<section class="bg-[#FDFBF7] py-8 sm:py-14 px-4 sm:px-6 md:px-12">
    <div class="max-w-[1200px] mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            <!-- Left Intro Column -->
            <div class="lg:col-span-4 space-y-4">
                <span class="section-label block"><?php echo e($getSetting('collab_label', __('site.corporate_page.collab_label'))); ?></span>
                <h2 class="font-['Cormorant_Garamond'] text-3xl sm:text-5xl font-light text-[#2C2520] leading-tight">
                    <?php echo e($getSetting('collab_title', __('site.corporate_page.collab_title'))); ?> <span class="italic text-[#D87C2E]"><?php echo e($getSetting('collab_title_italic', __('site.corporate_page.collab_title_italic'))); ?></span>
                </h2>
                <div class="orange-divider"></div>
                <p class="font-['Inter'] text-sm sm:text-base text-[#5B524A] leading-relaxed">
                    <?php echo e($getSetting('collab_desc', __('site.corporate_page.collab_desc'))); ?>

                </p>
            </div>

            <!-- Right Cards Grid (Stacked one-by-one on mobile, BIG-SMALL-SMALL-BIG on desktop) -->
            <div class="lg:col-span-8 grid grid-cols-12 gap-5 sm:gap-6">
                
                <!-- Card 1: CSR Sponsorship (Top Left - BIG on desktop, full width on mobile) -->
                <div class="col-span-12 sm:col-span-7 bg-[#FFF6EF] border border-[#FADECB] rounded-3xl p-6 sm:p-8 flex flex-col justify-between hover:shadow-md transition-all duration-300 relative overflow-hidden min-h-[200px] sm:min-h-[240px]">
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#E86424] text-white flex items-center justify-center mb-4 sm:mb-5 shadow-sm">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 15h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 17"/>
                                <path d="m7 21 1.6-1.4c.4-.4.9-.6 1.4-.6h4c.6 0 1.1-.2 1.4-.6L21 13"/>
                                <path d="M15 9h-2a2 2 0 1 0 0 4h3c.6 0 1.1-.2 1.4-.6L21 7"/>
                                <path d="m17 3-1.6 1.4c-.4.4-.9.6-1.4.6h-4c-.6 0-1.1.2-1.4.6L3 11"/>
                            </svg>
                        </div>
                        <h3 class="font-['Inter'] text-lg sm:text-xl font-bold text-[#2C2520] mb-2 sm:mb-2.5"><?php echo e($getSetting('pathway_csr_title', __('site.corporate_page.pathways.csr.title'))); ?></h3>
                        <p class="font-['Inter'] text-sm text-[#5B524A] leading-relaxed max-w-[90%]"><?php echo e($getSetting('pathway_csr_desc', __('site.corporate_page.pathways.csr.desc'))); ?></p>
                    </div>
                    <!-- Bottom Right Illustration: Artisan Line Art -->
                    <div class="absolute bottom-0 right-0 pointer-events-none opacity-25 translate-x-2 translate-y-2">
                        <svg width="140" height="110" viewBox="0 0 140 110" fill="none" stroke="#E86424" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="40" cy="30" r="10"/>
                            <path d="M20 80 v-25 c0-8 8-15 18-15 s18 7 18 15 v25 M10 80 h50"/>
                            <circle cx="95" cy="40" r="9"/>
                            <path d="M80 80 v-20 c0-7 7-12 13-12 s13 5 13 12 v20 M70 80 h45"/>
                        </svg>
                    </div>
                </div>

                <!-- Card 2: Corporate Gifting (Top Right - SMALL on desktop, full width on mobile) -->
                <div class="col-span-12 sm:col-span-5 bg-[#FFF8F2] border border-[#FBEAD6] rounded-3xl p-6 sm:p-8 flex flex-col justify-between hover:shadow-md transition-all duration-300 relative overflow-hidden min-h-[200px] sm:min-h-[240px]">
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#E86424] text-white flex items-center justify-center mb-4 sm:mb-5 shadow-sm">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 12 20 22 4 22 4 12"/>
                                <rect x="2" y="7" width="20" height="5"/>
                                <line x1="12" y1="22" x2="12" y2="7"/>
                                <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/>
                                <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                            </svg>
                        </div>
                        <h3 class="font-['Inter'] text-lg sm:text-xl font-bold text-[#2C2520] mb-2 sm:mb-2.5"><?php echo e($getSetting('pathway_gifting_title', __('site.corporate_page.pathways.gifting.title'))); ?></h3>
                        <p class="font-['Inter'] text-sm text-[#5B524A] leading-relaxed"><?php echo e($getSetting('pathway_gifting_desc', __('site.corporate_page.pathways.gifting.desc'))); ?></p>
                    </div>
                    <!-- Bottom Right Illustration: Gift Box & Bowl Art -->
                    <div class="absolute bottom-0 right-0 pointer-events-none opacity-80 translate-x-1 translate-y-1">
                        <svg width="120" height="100" viewBox="0 0 120 100" fill="none">
                            <ellipse cx="25" cy="75" rx="18" ry="8" fill="#D87C2E" opacity="0.2" stroke="#D87C2E" stroke-width="1.5"/>
                            <rect x="55" y="45" width="55" height="42" rx="5" fill="#D87C2E" opacity="0.18" stroke="#D87C2E" stroke-width="1.5"/>
                            <rect x="50" y="37" width="65" height="12" rx="3" fill="#D87C2E" opacity="0.3" stroke="#D87C2E" stroke-width="1.5"/>
                            <path d="M82.5 37 v50 M50 43 h65" stroke="#D87C2E" stroke-width="1.8"/>
                            <path d="M105 37 C110 22 116 16 112 8 M106 28 C112 24 116 18 110 14" stroke="#4EAD7B" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                <!-- Card 3: Solidarity Projects (Bottom Left - SMALL on desktop, full width on mobile) -->
                <div class="col-span-12 sm:col-span-5 bg-[#F2F8F4] border border-[#D5EBDC] rounded-3xl p-6 sm:p-8 flex flex-col justify-between hover:shadow-md transition-all duration-300 relative overflow-hidden min-h-[200px] sm:min-h-[240px]">
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#4EAD7B] text-white flex items-center justify-center mb-4 sm:mb-5 shadow-sm">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                            </svg>
                        </div>
                        <h3 class="font-['Inter'] text-lg sm:text-xl font-bold text-[#2C2520] mb-2 sm:mb-2.5"><?php echo e($getSetting('pathway_solidarity_title', __('site.corporate_page.pathways.solidarity.title'))); ?></h3>
                        <p class="font-['Inter'] text-sm text-[#5B524A] leading-relaxed"><?php echo e($getSetting('pathway_solidarity_desc', __('site.corporate_page.pathways.solidarity.desc'))); ?></p>
                    </div>
                    <!-- Bottom Right Illustration: Leaves Botanical Art -->
                    <div class="absolute bottom-0 right-0 pointer-events-none opacity-40 translate-x-1 translate-y-1">
                        <svg width="110" height="100" viewBox="0 0 110 100" fill="none" stroke="#4EAD7B" stroke-width="1.5" stroke-linecap="round">
                            <path d="M100 90 C75 65 50 40 60 8 M75 65 C60 55 50 42 62 34 M68 48 C50 40 42 28 54 20"/>
                            <path d="M75 65 C92 60 100 48 88 40 M68 48 C84 44 92 32 80 24"/>
                        </svg>
                    </div>
                </div>

                <!-- Card 4: Employee Engagement (Bottom Right - BIG on desktop, full width on mobile) -->
                <div class="col-span-12 sm:col-span-7 bg-[#F0F5FE] border border-[#D6E3FA] rounded-3xl p-6 sm:p-8 flex flex-col justify-between hover:shadow-md transition-all duration-300 relative overflow-hidden min-h-[200px] sm:min-h-[240px]">
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-full bg-[#3B71E8] text-white flex items-center justify-center mb-4 sm:mb-5 shadow-sm">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <h3 class="font-['Inter'] text-lg sm:text-xl font-bold text-[#2C2520] mb-2 sm:mb-2.5"><?php echo e($getSetting('pathway_employee_title', __('site.corporate_page.pathways.employee.title'))); ?></h3>
                        <p class="font-['Inter'] text-sm text-[#5B524A] leading-relaxed max-w-[90%]"><?php echo e($getSetting('pathway_employee_desc', __('site.corporate_page.pathways.employee.desc'))); ?></p>
                    </div>
                    <!-- Bottom Right Illustration: Team High-Five Silhouette -->
                    <div class="absolute bottom-0 right-0 pointer-events-none opacity-20 translate-x-2 translate-y-2">
                        <svg width="170" height="100" viewBox="0 0 170 100" fill="#3B71E8">
                            <circle cx="25" cy="32" r="10"/>
                            <path d="M10 100 v-28 c0-8 7-15 15-15 s15 7 15 15 v28 Z"/>
                            <path d="M25 52 L50 25 L58 31 L36 60 Z"/>
                            <circle cx="62" cy="25" r="10"/>
                            <path d="M47 100 v-36 c0-8 7-15 15-15 s15 7 15 15 v36 Z"/>
                            <path d="M62 45 L78 20 L86 26 L72 50 Z"/>
                            <circle cx="102" cy="25" r="10"/>
                            <path d="M87 100 v-36 c0-8 7-15 15-15 s15 7 15 15 v36 Z"/>
                            <path d="M102 45 L86 20 L78 26 L92 50 Z"/>
                            <circle cx="140" cy="32" r="10"/>
                            <path d="M125 100 v-28 c0-8 7-15 15-15 s15 7 15 15 v28 Z"/>
                            <path d="M140 52 L115 25 L107 31 L129 60 Z"/>
                        </svg>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ─── BIA CAFE FEATURE ─── -->
<section class="bg-[#F8F2EA] py-8 sm:py-14 px-4 overflow-hidden">
    <div class="max-w-[1200px] mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            
            <!-- Image Column -->
            <div class="relative">
                <div class="rounded-3xl overflow-hidden border border-[rgba(216,124,46,0.15)] shadow-lg h-[320px] sm:h-[440px]">
                    <img src="<?php echo e($getSetting('cafe_image', asset('images/projects/bia_cafe.png'))); ?>" alt="BIA Cafe interior" class="w-full h-full object-cover" />
                </div>
                <!-- Mini floating badge -->
                <div style="position:absolute;bottom:20px;right:-10px;background:#fff;border-radius:12px;padding:10px 16px;box-shadow:0 8px 32px rgba(44,37,32,0.08);border:1px solid rgba(216,124,46,0.15);">
                    <div style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;color:#D87C2E;line-height:1;"><?php echo e($getSetting('cafe_location_val', __('site.corporate_page.cafe.location_val'))); ?></div>
                    <div style="font-family:'Inter',sans-serif;font-size:10px;color:#8A7860;margin-top:2px;text-transform:uppercase;letter-spacing:0.05em;"><?php echo e($getSetting('cafe_location_label', __('site.corporate_page.cafe.location_label'))); ?></div>
                </div>
            </div>

            <!-- Content Column -->
            <div>
                <p class="section-label mb-2"><?php echo e($getSetting('cafe_label', __('site.corporate_page.cafe.label'))); ?></p>
                <h2 class="section-heading text-3xl sm:text-5xl mb-4"><?php echo e($getSetting('cafe_title', __('site.corporate_page.cafe.title'))); ?> <span style="font-style:italic;color:#D87C2E;"><?php echo e($getSetting('cafe_title_italic', __('site.corporate_page.cafe.title_italic'))); ?></span></h2>
                <div class="orange-divider mb-6"></div>
                <p class="body-text text-sm sm:text-base mb-4">
                    <?php echo e($getSetting('cafe_desc_p1', __('site.corporate_page.cafe.desc_p1'))); ?>

                </p>
                <p class="body-text text-sm sm:text-base mb-6">
                    <?php echo e($getSetting('cafe_desc_p2', __('site.corporate_page.cafe.desc_p2'))); ?>

                </p>

                <!-- Social Media Buttons -->
                <div class="flex flex-wrap items-center gap-4">
                    <a href="https://www.instagram.com/bia__cafe/" target="_blank" class="social-link-btn text-[#fff] bg-[#D87C2E] hover:bg-[#b86c28]">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        <?php echo e($getSetting('cafe_instagram', __('site.corporate_page.cafe.instagram'))); ?>

                    </a>
                    <a href="https://www.facebook.com/BIAcafe.kathmandu" target="_blank" class="social-link-btn text-[#D87C2E] border border-[#D87C2E] hover:bg-[rgba(216,124,46,0.05)]">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M14.25 12h-1.5v4.5H11.25V12h-1v-2h1V8.75c0-1.25.75-2 2-2h1.5v2-2c-.5 0-.75.25-.75.75V10h1.75z"/></svg>
                        <?php echo e($getSetting('cafe_facebook', __('site.corporate_page.cafe.facebook'))); ?>

                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── CTA BANNER ─── -->
<section class="relative bg-black py-10 sm:py-16 px-4 text-center overflow-hidden">
    <img src="<?php echo e(asset('images/banner.png')); ?>" alt="Prayer Flags" class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative z-10 max-w-2xl mx-auto space-y-4">
        <h2 class="font-['Cormorant_Garamond',serif] text-3xl sm:text-4xl font-light text-white leading-tight"><?php echo e($getSetting('cta_title', __('site.corporate_page.cta.title'))); ?></h2>
        <p class="font-['Inter',sans-serif] text-sm text-white/80 leading-relaxed max-w-xl mx-auto">
            <?php echo e($getSetting('cta_desc', __('site.corporate_page.cta.desc'))); ?>

        </p>
        <div class="flex flex-row items-center justify-center gap-4 pt-2">
            <a href="/contact" class="inline-flex items-center px-6 py-2.5 bg-[#D87C2E] text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:bg-[#b86c28]"><?php echo e($getSetting('cta_btn', __('site.corporate_page.cta.btn'))); ?></a>
        </div>
    </div>
</section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/support-bia/corporate.blade.php ENDPATH**/ ?>