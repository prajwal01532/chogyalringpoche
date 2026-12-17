<?php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.home.{$key}";
        $val = $settings[$key] ?? null;

        if (empty($val)) {
            $val = $default;
        }

        if (is_string($val) && preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $val)) {
            if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://') || str_starts_with($val, '//')) {
                return $val;
            }
            $clean = ltrim($val, '/');
            if (str_starts_with($clean, 'storage/')) {
                return asset($clean);
            }
            if (file_exists(public_path($clean))) {
                return asset($clean);
            }
            return asset('storage/' . $clean);
        }

        if (App::getLocale() !== 'en') {
            if (Lang::has($transKey)) {
                return __($transKey);
            }
            if (is_string($val) && !empty(trim($val)) && !filter_var($val, FILTER_VALIDATE_URL)) {
                return \App\Helpers\TranslationHelper::translate($val, App::getLocale());
            }
        }
        return $val;
    };

    $t = function($text) {
        if (App::getLocale() !== 'en' && !empty($text)) {
            return \App\Helpers\TranslationHelper::translate($text, App::getLocale());
        }
        return $text;
    };
?>
<div class="w-full bg-[#FDFBF7]">
    <!-- Hero Section -->
    <section class="relative w-full min-h-[580px] sm:min-h-0 sm:h-[90vh] overflow-hidden">
        <!-- Hero Background Image -->
        <div class="absolute inset-0">
            <img
                src="<?php echo e($getSetting('hero_image', asset('images/herosection.png'))); ?>"
                alt="Chogyal Rinpoche overlooking mountains at sunrise"
                class="w-full h-full object-cover object-[38%_15%] sm:object-[25%_15%]"
                loading="eager"
                fetchpriority="high"
                decoding="async"
            />
            
            <!-- Right-side gradient overlay — softer fade so image is clear -->
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to left, rgba(253,251,247,0.95) 0%, rgba(253,251,247,0.82) 45%, rgba(253,251,247,0.2) 75%, transparent 100%);"></div>
            
            <!-- Soft gradient blending straight into the white section below -->
            <div class="absolute bottom-[-2px] left-0 right-0 h-[90px] pointer-events-none" style="background: linear-gradient(to top, #FDFBF7 0%, #FDFBF7 20px, rgba(253,251,247,0.3) 70%, transparent 100%); z-index: 5;"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 w-full min-h-[580px] sm:min-h-0 sm:h-full flex items-start sm:items-center justify-center pt-4 pb-12 sm:pt-0 sm:pb-0">
            <div class="max-w-[1400px] w-full mx-auto px-4 sm:px-6 md:px-12 lg:px-16">
                <!-- Right-positioned text block -->
                <div class="w-[58%] sm:w-full ml-auto text-center py-0 sm:py-[60px]" style="max-width: 550px;">



                    <!-- Subtitle Label -->
                    <p class="mb-3 sm:mb-5" style="font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.2em; line-height: 1; color: #D87C2E; text-transform: uppercase;">
                        <?php echo e($getSetting('hero_subtitle', 'A LIFE OF COMPASSION AND WISDOM')); ?>

                    </p>
 
                    <!-- Main Headline — dark bold + italic orange last word -->
                    <h1 class="mb-4 sm:mb-6" style="font-family: 'Cormorant Garamond', serif; font-size: clamp(36px, 5.5vw, 64px); font-weight: 700; color: #2C2520; letter-spacing: 0.01em; line-height: 1.2;">
                        <?php
                            $title = $getSetting('hero_title', "Help others,\nLife is beautiful.");
                            // Split on last word to italicize + colour it orange
                            $lastSpacePos = strrpos(trim($title), ' ');
                            $mainPart = $lastSpacePos !== false ? substr($title, 0, $lastSpacePos + 1) : '';
                            $lastWord  = $lastSpacePos !== false ? substr($title, $lastSpacePos + 1) : $title;
                        ?>
                        <?php echo nl2br(e($mainPart)); ?><span style="font-style: italic; color: #D87C2E;"><?php echo e($lastWord); ?></span>
                    </h1>
 
                    <!-- Decorative Quote Divider -->
                    <div class="mb-4 sm:mb-6 flex items-center justify-center gap-4">
                        <div style="width: 70px; height: 1px; background: #D87C2E; opacity: 0.45;"></div>
                        <span style="font-family: 'Cormorant Garamond', serif; font-size: 44px; font-weight: 600; color: #D87C2E; line-height: 0.5; display: inline-block; transform: translateY(10px);">&ldquo;</span>
                        <div style="width: 70px; height: 1px; background: #D87C2E; opacity: 0.45;"></div>
                    </div>
 
                    <!-- Quote Text -->
                    <p class="mb-3 sm:mb-5 font-['Cormorant_Garamond',serif] italic font-medium text-[#2F2A26] text-center mx-auto text-[15px] sm:text-[28px] lg:text-[40px] leading-[1.5] sm:leading-[1.35] max-w-[320px] sm:max-w-[850px]">
                        &ldquo;<?php echo e($getSetting('hero_quote', 'Through wisdom, compassion and selfless action, we can create a more peaceful and meaningful world for all')); ?>&rdquo;
                    </p>
 
                    <!-- Attribution -->
                    <p class="mb-5 sm:mb-10 font-['Inter',sans-serif] font-semibold text-[#D87C2E] text-center uppercase tracking-[0.15em] text-[13px] sm:text-[16px] leading-none">
                        &mdash; <?php echo e($getSetting('hero_quote_author', 'Chogyal Rinpoche')); ?>

                    </p>
 
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 w-full px-4 sm:px-0">
                        <a href="/events" class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-3.5 sm:px-7 whitespace-nowrap" style="background: #D87C2E; color: #fff; border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 16px rgba(216,124,46,0.38);" onmouseover="this.style.background='#b86c28'" onmouseout="this.style.background='#D87C2E'">
                            <?php echo e($getSetting('hero_cta1_text', 'VIEW EVENTS')); ?>

                        </a>
                        <a href="/blogs" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-6 py-3.5 sm:px-7 whitespace-nowrap" style="background: transparent; border: 1.5px solid #2F2A26; color: #2F2A26; border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.background='#2F2A26';this.style.color='#fff'" onmouseout="this.style.background='transparent';this.style.color='#2F2A26'">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
                                <circle cx="12" cy="12" r="10"/>
                                <polygon points="10,8 16,12 10,16" fill="currentColor" stroke="none"/>
                            </svg>
                            <?php echo e($getSetting('hero_cta2_text', 'WATCH VIDEOS')); ?>

                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>    
    <!-- Bottom Features Strip (Transparent) -->
    <section class="relative z-20 w-full bg-transparent -mt-[80px] md:mt-0">
    <div class="max-w-[1200px] mx-auto px-4 flex justify-center hidden md:flex">
        <div style="display: flex; align-items: center; justify-content: center; gap: 36px;">
            <!-- Wisdom -->
            <a href="/media" style="display: flex; align-items: center; gap: 16px; text-decoration: none;" class="hover:opacity-85 transition-opacity">
                <div style="width: 48px; height: 48px; border-radius: 50%; border: 1.5px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/teaching.png')); ?>" class="w-5 h-5 object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Wisdom" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; line-height: 120%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.teachings')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 120%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.timeless')); ?></div>
                </div>
            </a>

            <div style="width: 1px; height: 32px; background: rgba(216, 124, 46, 0.15);"></div>

            <!-- Events -->
            <a href="#events" style="display: flex; align-items: center; gap: 16px; text-decoration: none;" class="hover:opacity-85 transition-opacity">
                <div style="width: 48px; height: 48px; border-radius: 50%; border: 1.5px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/events.png')); ?>" class="w-5 h-5 object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Events" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; line-height: 120%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.events')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 120%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.join_events')); ?></div>
                </div>
            </a>

            <div style="width: 1px; height: 32px; background: rgba(216, 124, 46, 0.15);"></div>

            <!-- Humanitarian Work -->
            <a href="#humanitarian" style="display: flex; align-items: center; gap: 16px; text-decoration: none;" class="hover:opacity-85 transition-opacity">
                <div style="width: 48px; height: 48px; border-radius: 50%; border: 1.5px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/humanitarian.png')); ?>" class="w-5 h-5 object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Humanitarian Work" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; line-height: 120%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.humanitarian')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 120%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.compassion_in_action')); ?></div>
                </div>
            </a>

            <div style="width: 1px; height: 32px; background: rgba(216, 124, 46, 0.15);"></div>

            <!-- Organizations -->
            <a href="#organizations" style="display: flex; align-items: center; gap: 16px; text-decoration: none;" class="hover:opacity-85 transition-opacity">
                <div style="width: 48px; height: 48px; border-radius: 50%; border: 1.5px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/organization.png')); ?>" class="w-5 h-5 object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Organizations" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; line-height: 120%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.organizations')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 120%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.network')); ?></div>
                </div>
            </a>
        </div>
    </div>

    <!-- Mobile version (stacked vertical card) -->
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 md:hidden mt-12">
        <div style="background: #F6F0E8; border-radius: 24px; padding: 24px 20px; display: flex; flex-direction: column; gap: 20px;">
            <!-- Teachings -->
            <a href="#teachings" style="display: flex; align-items: center; gap: 16px; text-decoration: none;">
                <div style="width: 44px; height: 44px; border-radius: 50%; border: 1.5px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/teaching.png')); ?>" class="w-[18px] h-[18px] object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Teachings" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 500; line-height: 100%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.teachings')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 100%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.timeless')); ?></div>
                </div>
            </a>

            <!-- Events -->
            <a href="#events" style="display: flex; align-items: center; gap: 16px; text-decoration: none;">
                <div style="width: 44px; height: 44px; border-radius: 50%; border: 1.5px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/events.png')); ?>" class="w-[18px] h-[18px] object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Events" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 500; line-height: 100%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.events')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 100%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.join_events')); ?></div>
                </div>
            </a>

            <!-- Humanitarian Work -->
            <a href="#humanitarian" style="display: flex; align-items: center; gap: 16px; text-decoration: none;">
                <div style="width: 44px; height: 44px; border-radius: 50%; border: 1px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/humanitarian.png')); ?>" class="w-[18px] h-[18px] object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Humanitarian Work" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 500; line-height: 100%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.humanitarian')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 100%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.compassion_in_action')); ?></div>
                </div>
            </a>

            <!-- Organizations -->
            <a href="#organizations" style="display: flex; align-items: center; gap: 16px; text-decoration: none;">
                <div style="width: 44px; height: 44px; border-radius: 50%; border: 1.5px solid #D87C2E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                    <img src="<?php echo e(asset('images/organization.png')); ?>" class="w-[18px] h-[18px] object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="Organizations" />
                </div>
                <div style="white-space: nowrap;">
                    <div style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 500; line-height: 100%; letter-spacing: 0.02em; color: #2F2A26; margin-bottom: 2px;"><?php echo e(__('site.strip.organizations')); ?></div>
                    <div style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; line-height: 100%; letter-spacing: 0.02em; color: rgba(90, 75, 58, 0.6);"><?php echo e(__('site.strip.network')); ?></div>
                </div>
            </a>
        </div>
    </div>
</section>

    <!-- A Life Dedicated to Compassion and Wisdom Section -->
    <section class="relative bg-[#FDFBF7] pt-10 sm:pt-4 pb-6 sm:pb-10 lg:pb-14 px-4 sm:px-6 md:px-12 lg:px-8">
        <div class="max-w-[1200px] mx-auto">
            
            <!-- Main Content Grid -->
            <div class="flex flex-col lg:flex-row gap-12 lg:gap-16 items-center">
                
                <!-- Left Column: Text Content -->
                <div class="w-full lg:w-[35%] order-1">
                    <!-- Section Label -->
                    
 
                    <!-- Heading -->
                    <h2 class="mb-3 sm:mb-8" style="font-family: 'Cormorant Garamond', serif; font-size: clamp(36px, 4vw, 44px); font-weight: 500; line-height: 1.25; color: #332C27; letter-spacing: -0.01em;">
                        <?php echo nl2br(e($getSetting('life_service_title', "A Life Dedicated to\nCompassion and Wisdom"))); ?>

                    </h2>
 
                    <!-- First Paragraph -->
                    <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 400; line-height: 1.7; color: #5B524A; margin-bottom: 24px;">
                        <?php echo e($getSetting('life_service_paragraph_1', "Chogyal Rinpoche's journey reflects a life shaped by early spiritual calling and years of disciplined practice.")); ?>

                    </p>
 
                    <!-- Second Paragraph -->
                    <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 400; line-height: 1.7; color: #5B524A; margin-bottom: 40px;">
                        <?php echo e($getSetting('life_service_paragraph_2', 'Rooted in the belief that all traditions seek the same essence of happiness, his work today extends beyond formal roles.')); ?>

                    </p>
 
                    <!-- Quote Block -->
                    <div style="display: flex; gap: 20px; margin-bottom: 40px;">
                        <!-- Quote Icon & Line Column -->
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 10px; flex-shrink: 0;">
                            <div style="width: 48px; height: 47px; font-family: 'Cormorant Garamond', serif; font-size: 76px; font-weight: 600; color: #D87C2E; line-height: 47px; display: flex; align-items: center; justify-content: center; user-select: none; margin-top: -4px;">“</div>
                            <div style="width: 1.5px; width: 1.5px; background-color: rgba(216, 124, 46, 0.3); flex-grow: 1; min-height: 40px;"></div>
                        </div>
                        <!-- Quote Content Column -->
                        <div style="padding-top: 4px;">
                            <p style="font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 400; line-height: 1.5; color: #4A4036; margin: 0 0 12px 0; font-style: italic;">
                                <?php echo e($getSetting('life_service_quote', 'The purpose of life is not to chase happiness, but to become the reason for it in someone else life.')); ?>

                            </p>
                            <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 500; color: #D87C2E; margin: 0; font-style: italic;">
                                - <?php echo e($getSetting('life_service_quote_author', 'Chogyal Rinpoche')); ?>

                            </p>
                        </div>
                    </div>
 
                    <!-- Learn More Link -->
                    <a href="/about" style="font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: #D87C2E; text-transform: uppercase; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border-bottom: 1px solid rgba(216, 124, 46, 0.4); padding-bottom: 4px; transition: all 0.3s ease;" onmouseover="this.style.borderColor='#D87C2E'" onmouseout="this.style.borderColor='rgba(216, 124, 46, 0.4)'">
                        <?php echo e($getSetting('life_service_learn_more_text', 'LEARN MORE ABOUT RINPOCHE')); ?>

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
 
                <!-- Right Column: Image -->
                <div class="w-full lg:w-[65%] order-2 relative flex justify-end">
                    <div class="relative">
                        <!-- The Image -->
                        <img 
                            src="<?php echo e($getSetting('life_service_image', asset('images/2ded5d369ffc8d87f95f2fcc3db1f5671f209e3a.png'))); ?>"
                            alt="Chogyal Rinpoche sitting inside with flowers"
                            class="w-full lg:w-[700px] lg:h-[750px] h-auto object-cover"
                            style="border-radius: 20px 20px 0 0;"
                        />
                        <!-- Soft Bottom Fade to Background -->
                        <div class="absolute bottom-0 left-0 w-full h-[120px]" style="background: linear-gradient(to top, #FDFBF7 0%, rgba(253,251,247,0.8) 10%, transparent 100%); pointer-events: none;"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Guidance for Everyday Life Section -->
  <section class="relative bg-[#FDFBF7] pt-6 sm:pt-8 pb-4 px-4 sm:px-6 md:px-12 lg:px-16 overflow-hidden">

    <div class="max-w-[1200px] mx-auto">

        <!-- Top Row: Heading + Quote side by side -->
        <div class="hidden lg:flex items-start justify-between gap-25 mb-12">
            <!-- Heading Block -->
            <div class="max-w-xl">
                <p style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; letter-spacing: 0.02em; color: #D87C2E; text-transform: uppercase; margin-bottom: 6px; line-height: 100%;">
                    <?php echo e($getSetting('guidance_label', 'WAYS OF PRACTICE')); ?>

                </p>
                <div style="display: flex; align-items: center; width: 60px; margin-bottom: 20px;">
                    <div style="flex: 1; height: 1px; background-color: #D87C2E; opacity: 0.5;"></div>
                    <div style="width: 5px; height: 5px; border-radius: 50%; background-color: #D87C2E; margin: 0 4px;"></div>
                    <div style="flex: 1; height: 1px; background-color: #D87C2E; opacity: 0.5;"></div>
                </div>
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 44px; font-weight: 400; line-height: 1.25; color: #332C27; margin-bottom: 16px;">
                    <?php echo e($getSetting('guidance_heading', 'Guidance for Everyday Life')); ?>

                </h2>
                <p style="font-family: 'Inter', sans-serif; font-size: 16px; font-weight: 400; line-height: 1.6; color: #5D534C; margin: 0;">
                    <?php echo $getSetting('guidance_desc', 'Simple practices and insights to help <br> you live with awareness, purpose, and peace.'); ?>

                </p>
            </div>
            <!-- Quote Block -->
            <div style="max-width: 520px; display: flex; gap: 48px; padding-top: 40px;">
                <!-- Left: " mark stacked above vertical line -->
                <div style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0;">
                    <div style="font-family: 'Cormorant Garamond', serif; font-size: 110px; font-weight: 600; color: #D87C2E; line-height: 0.5; flex-shrink: 0;">&ldquo;</div>
                    <div style="width: 2px; flex: 1; min-height: 60px; background: linear-gradient(to bottom, rgba(216, 124, 46,0.6) 0%, rgba(216, 124, 46,0.1) 100%);"></div>
                </div>
                <!-- Right: quote text + attribution -->
                <div style="padding-top: 8px; padding-left: 16px;">
                    <p style="font-family: 'Cormorant Garamond', serif; font-size: 24px; font-style: italic; font-weight: 600; line-height: normal; letter-spacing: 0.24px; color: #2F2A26; margin-bottom: 12px;">
                        <?php echo e($getSetting('guidance_quote', 'Wisdom is not just to be understood, but to be lived. In small ways, everyday.')); ?>

                    </p>
                    <p style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; color: #D87C2E; font-style: italic; margin: 0;">
                        - <?php echo e($getSetting('guidance_quote_author', 'Chogyal Rinpoche')); ?>

                    </p>
                </div>
            </div>
        </div>

        <!-- Mobile: heading + quote stacked -->
        <div class="flex lg:hidden flex-col gap-4 mb-5">
            <div>
                <p style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; letter-spacing: 0.02em; color: #D87C2E; text-transform: uppercase; margin-bottom: 4px;"><?php echo e($getSetting('guidance_label', 'WAYS OF PRACTICE')); ?></p>
                <div style="display: flex; align-items: center; width: 60px; margin-bottom: 10px;">
                    <div style="flex: 1; height: 1px; background-color: #D87C2E; opacity: 0.5;"></div>
                    <div style="width: 5px; height: 5px; border-radius: 50%; background-color: #D87C2E; margin: 0 4px;"></div>
                    <div style="flex: 1; height: 1px; background-color: #D87C2E; opacity: 0.5;"></div>
                </div>
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 400; line-height: 120%; color: #332C27; margin-bottom: 10px;">
                    <?php echo e($getSetting('guidance_heading', 'Guidance for Everyday Life')); ?>

                </h2>
                <div style="width: 90%; height: 1px; background-color: #D87C2E; opacity: 0.4; margin-bottom: 10px;"></div>
                <p style="font-family: 'Inter', sans-serif; font-size: 15px; line-height: 145%; color: #2F2A26; margin-bottom: 12px;">
                    <?php echo $getSetting('guidance_desc', 'Simple practices and insights to help<br>you live with awareness, purpose, and peace.'); ?>

                </p>
            </div>
            <div style="display: flex; gap: 24px; border-left: 2px solid rgba(216, 124, 46,0.3); padding-left: 24px;">
                <div style="font-family: 'Cormorant Garamond', serif; font-size: 52px; font-weight: 600; color: #D87C2E; line-height: 0.5; margin-top: 2px; flex-shrink: 0;">&ldquo;</div>
                <div>
                    <p style="font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 400; line-height: 130%; color: #2F2A26; font-style: italic; margin-bottom: 6px;"><?php echo e($getSetting('guidance_quote', 'Wisdom is not just to be understood, but to be lived. In small ways, everyday.')); ?></p>
                    <p style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: #D87C2E; font-style: italic; margin: 0;">- <?php echo e($getSetting('guidance_quote_author', 'Chogyal Rinpoche')); ?></p>
                </div>
            </div>
        </div>

        <!-- Cards Grid -->
        <?php
        $displayCards = $guidanceCards->count() > 0 ? $guidanceCards : collect([
            (object)['image_url' => null, 'title' => 'Mindful Presence',       'description' => 'Learn to anchor yourself in the present moment through simple breathing and awareness practices.'],
            (object)['image_url' => null, 'title' => 'Compassionate Action',   'description' => 'Discover how to embody kindness in your everyday interactions and daily decisions.'],
            (object)['image_url' => null, 'title' => 'Inner Stillness',        'description' => 'Cultivate a space of calm within yourself that steadily guides your responses to life.'],
            (object)['image_url' => null, 'title' => 'Walking the Path',       'description' => 'Practical wisdom for integrating spiritual practice into your daily routine with ease.'],
        ]);
        ?>
        <div 
            x-data="{
                scrollLeft: 0,
                cardWidth: 282,
                gap: 24,
                activeIndex: 1,
                isDesktop: window.innerWidth >= 1024,
                updateActive() {
                    const container = this.$refs.container;
                    if (!container) return;
                    const cardWidthWithGap = this.cardWidth + this.gap;
                    this.activeIndex = Math.round(container.scrollLeft / cardWidthWithGap) + 1;
                }
            }"
            @resize.window="isDesktop = window.innerWidth >= 1024"
            @init="
                setTimeout(() => {
                    const container = $refs.container;
                    if (container) {
                        const firstCard = container.firstElementChild;
                        if (firstCard) {
                            cardWidth = firstCard.offsetWidth;
                            const nextCard = firstCard.nextElementSibling;
                            if (nextCard) {
                                gap = nextCard.getBoundingClientRect().left - firstCard.getBoundingClientRect().right;
                            }
                        }
                    }
                }, 100);
            "
            class="relative w-full"
        >
            <div 
                x-ref="container" 
                @scroll.debounce.10ms="updateActive()"
                class="flex overflow-x-auto items-end gap-6 pb-2 sm:pb-8 scrollbar-hide snap-x snap-mandatory"
                style="scrollbar-width: none; -ms-overflow-style: none;"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $displayCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $cardTitleKey = "site.home.guidance_cards.{$index}.title";
                        $cardDescKey = "site.home.guidance_cards.{$index}.description";
                        $cardTitle = Lang::has($cardTitleKey) ? __($cardTitleKey) : $card->title;
                        $cardDesc = Lang::has($cardDescKey) ? __($cardDescKey) : $card->description;
                    ?>
                    <div 
                        class="relative rounded-lg overflow-hidden bg-[#2C2520] group cursor-pointer shadow-[0_10px_30px_rgba(0,0,0,0.08)] shrink-0 snap-start transition-all duration-500 w-[282px]"
                        :style="isDesktop ? (<?php echo e($index); ?> === activeIndex ? 'height: 473px' : (Math.abs(<?php echo e($index); ?> - activeIndex) === 1 ? 'height: 408px' : 'height: 363px')) : 'height: 280px'"
                    >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($card->image_url): ?>
                            <img src="<?php echo e($card->image_url); ?>" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="<?php echo e($cardTitle); ?>"/>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1A1613] via-[#1A1613]/50 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 w-full p-6 flex flex-col justify-end z-10">
                            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 400; color: #fff; margin-bottom: 8px;"><?php echo e($cardTitle); ?></h3>
                            <p style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; color: rgba(255,255,255,0.7); line-height: 1.5; max-width: 90%;"><?php echo e($cardDesc); ?></p>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </div>
</section>

    <!-- Think Freely Quote Section -->
    <section class="relative pt-3 sm:pt-20 pb-16 sm:pb-32 lg:pb-36 overflow-hidden flex items-center justify-center px-4 sm:px-6 md:px-12 lg:px-16 -mt-[1px]">
        <!-- Background Image -->
        <div class="absolute -top-[1px] bottom-0 left-0 right-0">
            <img 
                src="<?php echo e($getSetting('quote_think_freely_image', asset('images/9840699796f683f4ba0fdc65009c78fab5ee08a5.png'))); ?>"
                alt="Mountain monastery at sunset"
                class="w-full h-full object-cover"
                style="object-position: center 30%;"
            />
            <!-- Overlay gradient: white radial center, fading out to edges and merging to solid top and bottom -->
            <div class="absolute inset-0 z-0" style="background: radial-gradient(45% 80% at center, rgba(253,251,247,0.95) 0%, rgba(253,251,247,0.65) 60%, rgba(253,251,247,0) 100%), linear-gradient(to bottom, #FDFBF7 0%, rgba(253,251,247,0) 25%, rgba(253,251,247,0) 75%, #FDFBF7 100%);"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-[1400px] mx-auto text-center">

            <div style="width: 160px; height: 1px; background: linear-gradient(to right, transparent, #D87C2E 50%, transparent 100%); margin: 0 auto 20px auto;"></div>

            <!-- Large " mark -->
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 72px; font-weight: 600; color: #D87C2E; line-height: 0.8; margin-bottom: 24px;">&ldquo;</div>

            <!-- Main Quote Lines -->
            <div style="font-family: 'Cormorant Garamond', serif; font-size: clamp(28px, 4.5vw, 44px); font-weight: 500; line-height: 1.4; color: #2C2520; margin-bottom: 32px; font-style: italic; letter-spacing: 0.01em;">
                <?php echo nl2br(e($getSetting('quote_think_freely', "Think freely.\nQuestion what you believe.\nGo beyond your beliefs."))); ?>

            </div>

            <!-- Decorative horizontal line -->
            <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                <div style="width: 48px; height: 1px; background: linear-gradient(to right, transparent, #D87C2E);"></div>
                <div style="width: 24px; height: 1px; background: #D87C2E; opacity: 0.6;"></div>
                <div style="width: 48px; height: 1px; background: linear-gradient(to left, transparent, #D87C2E);"></div>
            </div>

            <!-- Attribution -->
            <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 400; color: #D87C2E; font-style: italic; letter-spacing: 0.05em;">
                <?php echo e($getSetting('quote_think_freely_author', 'Chogyal Rinpoche')); ?>

            </p>
        </div>

        <!-- Curved bottom mask -->
        <div class="absolute bottom-0 left-0 w-full pointer-events-none select-none z-20 h-[50px] sm:h-[80px] md:h-[120px] scale-y-105 origin-bottom" style="overflow: hidden;">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none" class="w-full h-full" style="display: block;">
                <path d="M0 100 Q720 -20, 1440 100 L1440 100 L0 100 Z" fill="#ffffff"/>
            </svg>
        </div>
    </section>

    <!-- Compassion in Action Section -->
    <section class="relative bg-white pt-1 sm:pt-4 pb-4 sm:pb-10 lg:pb-12 px-4 sm:px-6 md:px-12 lg:px-16 overflow-hidden -mt-[1px]">

        <div class="max-w-[1200px] mx-auto">

            <!-- Top row: Left text + Right featured card -->
            <div class="flex flex-col lg:flex-row gap-4 sm:gap-8 lg:gap-12 mb-4 sm:mb-8">

                <!-- Left: Text content -->
                <div class="w-full lg:w-5/12 flex flex-col justify-center">
                    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(32px, 4vw, 52px); font-weight: 600; line-height: 1.15; color: #2C2520; letter-spacing: -0.01em;" class="mb-1 sm:mb-1">
                        <?php echo e($getSetting('compassion_title', 'Compassion in Action.')); ?>

                    </h2>
                    <p style="font-family: 'Cormorant Garamond', serif; font-size: clamp(24px, 3vw, 38px); font-weight: 400; font-style: italic; color: #D87C2E; line-height: 1.2;" class="mb-2 sm:mb-6">
                        <?php echo e($getSetting('compassion_subtitle', 'Lives Transformed.')); ?>

                    </p>
                    <p style="font-family: 'Inter', sans-serif; font-size: 14px; sm:font-size: 15px; font-weight: 400; line-height: 1.6; color: #5B524A; max-width: 340px;" class="mb-3 sm:mb-8">
                        <?php echo e($getSetting('compassion_desc', 'From meditation and education to care and community these initiatives bring wisdom to life.')); ?>

                    </p>
                    <a href="/project" style="display: inline-flex; align-items: center; gap: 8px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; color: #D87C2E; text-decoration: none; text-transform: uppercase; border-bottom: 1px solid rgba(216, 124, 46,0.4); padding-bottom: 4px; width: fit-content; transition: border-color 0.3s;" onmouseover="this.style.borderColor='#D87C2E'" onmouseout="this.style.borderColor='rgba(216, 124, 46,0.4)'" class="mb-2 sm:mb-0">
                        <?php echo e($getSetting('compassion_link_text', 'EXPLORE OUR IMPACT')); ?>

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>

                <!-- Right: Featured Initiative Card -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featuredInitiative): ?>
                <?php
                    $featTitleKey = "site.home.initiatives.featured.title";
                    $featDescKey = "site.home.initiatives.featured.description";
                    $featTitle = Lang::has($featTitleKey) ? __($featTitleKey) : $featuredInitiative->title;
                    $featDesc = Lang::has($featDescKey) ? __($featDescKey) : $featuredInitiative->description;
                    $featDetailUrl = route('project.detail', 'bia-institute');
                ?>
                <div class="w-full lg:w-7/12 relative rounded-xl overflow-hidden min-h-[250px] sm:min-h-[280px] group cursor-pointer" style="background: #2C2520;" onclick="window.location.href='<?php echo e($featDetailUrl); ?>'">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featuredInitiative->image_url): ?>
                        <img src="<?php echo e($featuredInitiative->image_url); ?>" alt="<?php echo e($featTitle); ?>" class="absolute inset-0 w-full h-full object-cover opacity-80 transition-transform duration-700 group-hover:scale-105"/>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(20,16,12,0.85) 0%, rgba(20,16,12,0.3) 60%, transparent 100%);"></div>
                    <div class="absolute inset-0 p-6 sm:p-8 flex flex-col justify-end" style="max-width: 340px;">
                        <!-- Icon circle -->
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #ffffff; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; border: 1.5px solid #D87C2E;">
                            <img src="<?php echo e(asset('images/bia.png')); ?>" class="w-4 h-4 object-contain" style="filter: invert(56%) sepia(67%) saturate(638%) hue-rotate(346deg) brightness(97%) contrast(96%);" alt="BIA" />
                        </div>
                        <h3 style="font-family: 'Inter', sans-serif; font-size: 18px; sm:font-size: 20px; font-weight: 700; letter-spacing: 0.08em; color: #fff; margin-bottom: 8px;"><?php echo e(strtoupper($featTitle)); ?></h3>
                        <p style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; color: rgba(255,255,255,0.75); line-height: 1.5; margin-bottom: 12px;"><?php echo e($featDesc); ?></p>
                        <a href="<?php echo e($featDetailUrl); ?>" style="display: inline-flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: #D87C2E; text-decoration: none; text-transform: uppercase;">
                            DISCOVER THIS INITIATIVE
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <div class="w-full lg:w-7/12 relative rounded-xl overflow-hidden min-h-[250px] sm:min-h-[280px] bg-[#2C2520] flex items-center justify-center">
                    <p style="font-family: 'Inter', sans-serif; color: rgba(255,255,255,0.6);">No featured initiative available.</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="flex flex-col lg:flex-row gap-6 items-end w-full">
                <!-- Left: Static floral image -->
                <div class="hidden lg:flex rounded-xl overflow-hidden items-end justify-center bg-transparent shrink-0 w-[282px] mx-auto lg:mx-0" style="height: 363px;">
                    <img src="<?php echo e(asset('images/svg.png')); ?>" alt="Decorative floral illustration" style="max-width: 280px; width: 100%; opacity: 0.95;" />
                </div>

                <!-- Right: Scrollable cards container -->
                <div class="flex overflow-x-auto gap-6 pb-2 sm:pb-8 scrollbar-hide snap-x snap-mandatory flex-grow w-full" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $initiatives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $initiative): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $initTitleKey = "site.home.initiatives.item_{$index}.title";
                        $initDescKey = "site.home.initiatives.item_{$index}.description";
                        $initTitle = Lang::has($initTitleKey) ? __($initTitleKey) : $initiative->title;
                        $initDesc = Lang::has($initDescKey) ? __($initDescKey) : $initiative->description;

                        $titleLower = strtolower($initiative->title ?? '');
                        $detailUrl = match(true) {
                            str_contains($titleLower, 'sertshang') => route('project.detail', 'sertshang-home'),
                            str_contains($titleLower, 'repa') => route('project.detail', 'rural-education-support'),
                            str_contains($titleLower, 'buddhist') || str_contains($titleLower, 'nba') || str_contains($titleLower, 'association') => route('project.detail', 'bodhisattva-school'),
                            str_contains($titleLower, 'bia') => route('project.detail', 'bia-institute'),
                            default => route('project')
                        };
                    ?>
                    <div 
                        class="bg-white rounded-xl overflow-hidden shadow-[0_4px_24px_rgba(0,0,0,0.06)] group cursor-pointer shrink-0 snap-start w-[282px] flex flex-col justify-between"
                        style="height: 363px;"
                        onclick="window.location.href='<?php echo e($detailUrl); ?>'"
                    >
                        <div class="relative overflow-hidden flex-shrink-0 w-full h-[180px]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($initiative->image_url): ?>
                                <img src="<?php echo e($initiative->image_url); ?>" alt="<?php echo e($initTitle); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"/>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="p-5 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: #2C2520; margin-bottom: 8px;"><?php echo e($initTitle); ?></h3>
                                <p style="font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 400; color: #6B5F56; line-height: 1.6; margin-bottom: 16px;" class="line-clamp-3"><?php echo e($initDesc); ?></p>
                            </div>
                            <a href="<?php echo e($detailUrl); ?>" style="display: inline-flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: #D87C2E; text-decoration: none; text-transform: uppercase; border-bottom: 1px solid rgba(216, 124, 46,0.3); padding-bottom: 2px;" onmouseover="this.style.borderColor='#D87C2E'" onmouseout="this.style.borderColor='rgba(216, 124, 46,0.3)'">
                                LEARN MORE
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

        <!-- Curved bottom mask -->
        <div class="absolute bottom-0 left-0 w-full pointer-events-none select-none z-20 h-[35px] sm:h-[75px] md:h-[130px]" style="overflow: hidden; transform: translateY(1px);">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none" class="w-full h-full" style="display: block;">
                <path d="M0 0 Q720 120, 1440 0 L1440 100 L0 100 Z" fill="#FDFBF7"/>
            </svg>
        </div>
    </section>

<!-- Upcoming Sessions and Events Section -->
    <section class="relative bg-[#FDFBF7] pt-3 sm:pt-10 pb-2 sm:pb-10 px-4 sm:px-6 md:px-12 lg:px-16 overflow-hidden">
        
        <!-- Prayer flags banner image -->
        <div class="absolute -top-4 sm:-top-8 left-0 pointer-events-none select-none z-10" style="width: 750px; height: 260px; opacity: 0.75;">
            <img src="<?php echo e(asset('images/banner.png')); ?>" alt="Tibetan Prayer Flags" style="width: 100%; height: 100%; object-fit: contain; object-position: left top;" />
        </div>

        <div class="max-w-[1300px] mx-auto relative z-20">
            <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
                
                <!-- Left Column: Heading and info (shifted DOWN with top padding) -->
                <div class="w-full lg:w-5/12 flex flex-col justify-between pt-6 sm:pt-12 pb-2 mb-4 lg:mb-0">
                    <div>

                        
                        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(32px, 4vw, 44px); font-weight: 400; color: #2C2520; line-height: 1.25;" class="mb-2 sm:mb-4">
                            <?php echo e($getSetting('events_label', 'Upcoming')); ?> <span class="hidden lg:inline"><br></span><?php echo e($getSetting('events_heading_line2', 'Sessions and')); ?><br>
                            <span style="color: #D87C2E; font-style: italic;"><?php echo e($getSetting('events_heading_highlight', 'Events')); ?></span>
                        </h2>
                        
                        <p style="font-family: 'Inter', sans-serif; font-size: 14px; sm:font-size: 15px; font-weight: 400; line-height: 1.6; color: #6B5F56; max-width: 320px;" class="mb-3 sm:mb-6">
                            <?php echo e($getSetting('events_subtext', 'Explore upcoming retreats, sharings, and gatherings to deepen your practice and connection.')); ?>

                        </p>
                    </div>

                    <div>
                        <a href="/events" style="display: inline-flex; align-items: center; justify-content: center; height: 40px; border-radius: 20px; border: 1px solid rgba(216, 124, 46,0.4); font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; color: #D87C2E; text-decoration: none; text-transform: uppercase; transition: all 0.3s; padding: 0 20px;" onmouseover="this.style.backgroundColor='#D87C2E'; this.style.color='#FFF'" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#D87C2E'">
                            <?php echo e($getSetting('events_button_text', 'View All Events →')); ?>

                        </a>
                    </div>
                </div>

                <!-- Right Column: Timeline and event cards -->
                <div class="w-full lg:w-7/12">
                    
                    <!-- Filters Row -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-[rgba(216, 124, 46,0.15)] pb-3 mb-6 sm:mb-8 gap-3">
                        
                        <!-- Month Dropdown Select -->
                        <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false">
                            <button 
                                @click="open = !open" 
                                type="button"
                                style="display: flex; align-items: center; gap: 8px; background: #fff; padding: 6px 14px; border-radius: 8px; border: 1px solid rgba(216, 124, 46,0.3); font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600; color: #D87C2E; cursor: pointer;"
                                class="shadow-sm hover:border-[#D87C2E] transition-all"
                            >
                                <span class="text-[#8E7E73] font-normal text-xs">Month:</span>
                                <span><?php echo e($selectedMonth === 'all' ? 'All Months' : $selectedMonth); ?></span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-200" :class="open ? 'rotate-180' : ''"><polyline points="6 9 12 15 18 9"/></svg>
                            </button>

                            <!-- Floating Month Menu -->
                            <div 
                                x-show="open" 
                                x-transition 
                                class="absolute left-0 top-full mt-2 w-44 bg-white rounded-xl shadow-xl border border-[#D87C2E]/20 py-2 z-50 max-h-60 overflow-y-auto"
                                style="display: none;"
                            >
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['all' => 'All Months', 'January' => 'January', 'February' => 'February', 'March' => 'March', 'April' => 'April', 'May' => 'May', 'June' => 'June', 'July' => 'July', 'August' => 'August', 'September' => 'September', 'October' => 'October', 'November' => 'November', 'December' => 'December']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <button 
                                        type="button"
                                        wire:click="setMonth('<?php echo e($key); ?>')" 
                                        @click="open = false" 
                                        class="w-full text-left px-4 py-2 text-xs font-semibold transition-colors flex items-center justify-between <?php echo e($selectedMonth === $key ? 'text-[#D87C2E] bg-[#F8F2EA] font-bold' : 'text-[#6B5F56] hover:bg-[#F8F2EA]/50'); ?>"
                                    >
                                        <span><?php echo e($label); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedMonth === $key): ?>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>

                        <!-- Category Tags -->
                        <div class="flex items-center gap-2 sm:gap-4 flex-wrap">
                            <!-- All Activity -->
                            <button 
                                type="button"
                                wire:click="setCategory('all')"
                                style="font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; display: flex; align-items: center; gap: 6px;"
                                class="px-3.5 py-1.5 rounded-full transition-all duration-200 <?php echo e($selectedCategory === 'all' ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-transparent text-[#6B5F56] hover:text-[#D87C2E]'); ?>"
                            >
                                <?php echo e(__('site.events.all_activity')); ?>

                            </button>
                            <!-- Yoga: lotus/person icon -->
                            <button 
                                type="button"
                                wire:click="setCategory('yoga')"
                                style="font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; display: flex; align-items: center; gap: 6px;"
                                class="px-3.5 py-1.5 rounded-full transition-all duration-200 <?php echo e($selectedCategory === 'yoga' ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-transparent text-[#6B5F56] hover:text-[#D87C2E]'); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none"><path d="M6 4C6.39556 4 6.78224 3.8827 7.11114 3.66294C7.44004 3.44318 7.69638 3.13082 7.84776 2.76537C7.99913 2.39992 8.03874 1.99778 7.96157 1.60982C7.8844 1.22186 7.69392 0.865492 7.41421 0.585787C7.13451 0.306082 6.77814 0.115601 6.39018 0.0384303C6.00222 -0.0387401 5.60009 0.000866562 5.23463 0.152242C4.86918 0.303617 4.55682 0.559962 4.33706 0.88886C4.1173 1.21776 4 1.60444 4 2C4 2.53043 4.21071 3.03914 4.58579 3.41421C4.96086 3.78929 5.46957 4 6 4ZM6 1C6.19778 1 6.39112 1.05865 6.55557 1.16853C6.72002 1.27841 6.84819 1.43459 6.92388 1.61732C6.99957 1.80004 7.01937 2.00111 6.98079 2.19509C6.9422 2.38907 6.84696 2.56726 6.70711 2.70711C6.56725 2.84696 6.38907 2.9422 6.19509 2.98079C6.00111 3.01937 5.80004 2.99957 5.61732 2.92388C5.43459 2.84819 5.27841 2.72002 5.16853 2.55557C5.05865 2.39112 5 2.19778 5 2C5 1.73478 5.10536 1.48043 5.29289 1.29289C5.48043 1.10536 5.73478 1 6 1ZM12 5.5C12 5.63261 11.9473 5.75979 11.8536 5.85355C11.7598 5.94732 11.6326 6 11.5 6H6.5V7.67L9.69687 9.04063C9.7868 9.07915 9.86345 9.1432 9.91733 9.22485C9.97121 9.30651 9.99995 9.40217 10 9.5V12.5C10 12.6326 9.94732 12.7598 9.85355 12.8536C9.75979 12.9473 9.63261 13 9.5 13C9.36739 13 9.24021 12.9473 9.14645 12.8536C9.05268 12.7598 9 12.6326 9 12.5V9.83L6.09688 8.58563L1.33437 12.875C1.23575 12.9637 1.10593 13.0096 0.973484 13.0025C0.841036 12.9955 0.716807 12.9361 0.628125 12.8375C0.539443 12.7389 0.493573 12.6091 0.500606 12.4766C0.507638 12.3442 0.566998 12.2199 0.665625 12.1313L5.5 7.7775V6H0.5C0.367392 6 0.240215 5.94732 0.146447 5.85355C0.0526785 5.75979 0 5.63261 0 5.5C0 5.36739 0.0526785 5.24022 0.146447 5.14645C0.240215 5.05268 0.367392 5 0.5 5H11.5C11.6326 5 11.7598 5.05268 11.8536 5.14645C11.9473 5.24022 12 5.36739 12 5.5Z" fill="currentColor"/></svg>
                                <?php echo e(__('site.events.yoga')); ?>

                            </button>
                            <!-- Retreat: mountain/tent icon -->
                            <button 
                                type="button"
                                wire:click="setCategory('retreat')"
                                style="font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; display: flex; align-items: center; gap: 6px;"
                                class="px-3.5 py-1.5 rounded-full transition-all duration-200 <?php echo e($selectedCategory === 'retreat' ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-transparent text-[#6B5F56] hover:text-[#D87C2E]'); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none"><path d="M11.5581 7.08813C11.5075 7.05875 11.4519 7.03063 11.3944 7.00313C11.4519 6.97563 11.5075 6.9475 11.5581 6.91813C11.8447 6.75517 12.0963 6.53713 12.2983 6.27656C12.5003 6.01599 12.6488 5.71804 12.7351 5.39986C12.8215 5.08167 12.8441 4.74955 12.8016 4.4226C12.7591 4.09565 12.6524 3.78033 12.4875 3.49481C12.3227 3.20928 12.103 2.95918 11.8411 2.75891C11.5792 2.55864 11.2802 2.41215 10.9615 2.32788C10.6427 2.24361 10.3105 2.22322 9.9838 2.26788C9.65714 2.31254 9.34254 2.42138 9.05811 2.58812C9.00749 2.6175 8.95499 2.65062 8.90311 2.6875C8.90811 2.625 8.91124 2.5625 8.91124 2.5C8.91124 1.83696 8.64784 1.20107 8.179 0.732233C7.71016 0.263392 7.07428 0 6.41124 0C5.7482 0 5.11231 0.263392 4.64347 0.732233C4.17463 1.20107 3.91124 1.83696 3.91124 2.5C3.91124 2.55875 3.91124 2.62125 3.91936 2.6875C3.86749 2.65188 3.81499 2.6175 3.76436 2.58812C3.47993 2.42138 3.16533 2.31254 2.83867 2.26788C2.51201 2.22322 2.17974 2.24361 1.861 2.32788C1.54225 2.41215 1.24332 2.55864 0.981413 2.75891C0.719509 2.95918 0.499806 3.20928 0.334952 3.49481C0.170099 3.78033 0.0633508 4.09565 0.0208543 4.4226C-0.0216422 4.74955 0.000952125 5.08167 0.0873365 5.39986C0.173721 5.71804 0.322189 6.01599 0.524193 6.27656C0.726197 6.53713 0.977748 6.75517 1.26436 6.91813C1.31499 6.9475 1.37061 6.97563 1.42811 7.00313C1.37061 7.03063 1.31499 7.05875 1.26436 7.08813C0.977748 7.25108 0.726197 7.46912 0.524193 7.72969C0.322189 7.99026 0.173721 8.28821 0.0873365 8.60639C0.000952125 8.92458 -0.0216422 9.2567 0.0208543 9.58365C0.0633508 9.9106 0.170099 10.2259 0.334952 10.5114C0.499806 10.797 0.719509 11.0471 0.981413 11.2473C1.24332 11.4476 1.54225 11.5941 1.861 11.6784C2.17974 11.7626 2.51201 11.783 2.83867 11.7384C3.16533 11.6937 3.47993 11.5849 3.76436 11.4181C3.81499 11.3888 3.86749 11.3556 3.91936 11.3188C3.91436 11.3813 3.91124 11.4438 3.91124 11.5031C3.91124 12.1662 4.17463 12.8021 4.64347 13.2709C5.11231 13.7397 5.7482 14.0031 6.41124 14.0031C7.07428 14.0031 7.71016 13.7397 8.179 13.2709C8.64784 12.8021 8.91124 12.1662 8.91124 11.5031C8.91124 11.4444 8.90811 11.3819 8.90311 11.3188C8.95499 11.3544 9.00749 11.3888 9.05811 11.4181C9.43681 11.6375 9.8667 11.7531 10.3044 11.7531C10.5243 11.7528 10.7432 11.7238 10.9556 11.6669C11.4332 11.5389 11.8621 11.2721 12.1881 10.9003C12.5141 10.5285 12.7226 10.0684 12.787 9.57817C12.8515 9.08793 12.7692 8.58957 12.5505 8.14612C12.3317 7.70267 11.9864 7.33405 11.5581 7.08687V7.08813ZM4.91124 7.00313C4.91124 6.70645 4.99921 6.41644 5.16403 6.16977C5.32885 5.9231 5.56312 5.73084 5.83721 5.61731C6.1113 5.50377 6.4129 5.47407 6.70387 5.53195C6.99484 5.58983 7.26212 5.73269 7.4719 5.94246C7.68168 6.15224 7.82454 6.41952 7.88241 6.71049C7.94029 7.00146 7.91059 7.30306 7.79706 7.57715C7.68352 7.85124 7.49126 8.08551 7.24459 8.25033C6.99792 8.41515 6.70791 8.50313 6.41124 8.50313C6.01341 8.50313 5.63188 8.34509 5.35058 8.06379C5.06927 7.78248 4.91124 7.40095 4.91124 7.00313ZM9.55811 3.45375C9.72871 3.35526 9.91703 3.29133 10.1123 3.26562C10.3076 3.23991 10.5061 3.25292 10.6964 3.30391C10.8866 3.35489 11.065 3.44285 11.2213 3.56277C11.3776 3.68269 11.5087 3.83222 11.6072 4.00281C11.7057 4.17341 11.7696 4.36173 11.7953 4.55703C11.821 4.75233 11.808 4.95079 11.757 5.14106C11.706 5.33133 11.6181 5.5097 11.4982 5.66598C11.3782 5.82226 11.2287 5.95338 11.0581 6.05188C10.6662 6.27875 9.89499 6.435 8.86061 6.50125C8.75149 5.97209 8.47388 5.49253 8.06936 5.13438C8.64436 4.27063 9.16624 3.68062 9.55811 3.45375ZM6.41124 1.00312C6.80906 1.00312 7.19059 1.16116 7.4719 1.44246C7.7532 1.72377 7.91124 2.1053 7.91124 2.50312C7.91124 2.95563 7.66124 3.7025 7.20124 4.63188C6.68856 4.46021 6.13391 4.46021 5.62124 4.63188C5.16124 3.7025 4.91124 2.95563 4.91124 2.50312C4.91124 2.1053 5.06927 1.72377 5.35058 1.44246C5.63188 1.16116 6.01341 1.00312 6.41124 1.00312ZM1.21499 4.00313C1.31345 3.83246 1.44457 3.68287 1.60086 3.56289C1.75715 3.44291 1.93555 3.3549 2.12586 3.30388C2.31618 3.25286 2.51467 3.23984 2.71002 3.26556C2.90537 3.29127 3.09373 3.35522 3.26436 3.45375C3.65624 3.68062 4.17811 4.27063 4.75311 5.13438C4.34824 5.49302 4.0706 5.97329 3.96186 6.50313C2.92749 6.43688 2.15624 6.28063 1.76436 6.05438C1.59345 5.95591 1.44363 5.8247 1.32349 5.66827C1.20335 5.51183 1.11524 5.33323 1.06422 5.1427C1.01319 4.95217 1.00024 4.75344 1.02611 4.5579C1.05198 4.36235 1.11616 4.17383 1.21499 4.00313ZM3.26436 10.5525C2.91983 10.7514 2.51039 10.8053 2.12612 10.7023C1.74184 10.5994 1.41421 10.348 1.2153 10.0034C1.01639 9.65891 0.962486 9.24946 1.06546 8.86519C1.16842 8.48092 1.41983 8.15329 1.76436 7.95438C2.15624 7.7275 2.92749 7.57125 3.96186 7.505C4.07098 8.03416 4.34859 8.51372 4.75311 8.87187C4.17811 9.73562 3.65624 10.3256 3.26436 10.5525ZM6.41124 13.0031C6.01341 13.0031 5.63188 12.8451 5.35058 12.5638C5.06927 12.2825 4.91124 11.9009 4.91124 11.5031C4.91124 11.0506 5.16124 10.3038 5.62124 9.37438C6.13391 9.54604 6.68856 9.54604 7.20124 9.37438C7.66124 10.3038 7.91124 11.0506 7.91124 11.5031C7.91124 11.9009 7.7532 12.2825 7.4719 12.5638C7.19059 12.8451 6.80906 13.0031 6.41124 13.0031ZM11.6075 10.0031C11.509 10.1738 11.3779 10.3234 11.2216 10.4434C11.0653 10.5633 10.8869 10.6514 10.6966 10.7024C10.5063 10.7534 10.3078 10.7664 10.1125 10.7407C9.9171 10.715 9.72874 10.651 9.55811 10.5525C9.16624 10.3256 8.64436 9.73562 8.06936 8.87187C8.47423 8.51323 8.75187 8.03296 8.86061 7.50313C9.89499 7.56938 10.6662 7.72562 11.0581 7.95187C11.229 8.05034 11.3788 8.18155 11.499 8.33798C11.6191 8.49442 11.7072 8.67302 11.7583 8.86355C11.8093 9.05408 11.8222 9.25281 11.7964 9.44835C11.7705 9.6439 11.7063 9.83242 11.6075 10.0031ZM14.4967 4.2525C14.4991 5.43756 14.2589 6.61057 13.7911 7.69938C13.7364 7.81738 13.6378 7.90941 13.5164 7.95594C13.3949 8.00247 13.2601 7.99984 13.1405 7.9486C13.021 7.89736 12.9261 7.80156 12.876 7.68151C12.8259 7.56146 12.8246 7.42663 12.8723 7.30563C13.2843 6.34047 13.4967 5.30191 13.4967 4.2525C13.4967 3.20309 13.2843 2.16453 12.8723 1.19937C12.8442 1.13869 12.8285 1.07297 12.8262 1.00612C12.8239 0.93926 12.8351 0.872625 12.859 0.810157C12.883 0.747689 12.9192 0.690659 12.9656 0.642443C13.0119 0.594227 13.0675 0.555806 13.129 0.529455C13.1905 0.503104 13.2566 0.489358 13.3235 0.489033C13.3904 0.488708 13.4567 0.501809 13.5184 0.527561C13.5802 0.553313 13.6361 0.591192 13.6829 0.638954C13.7298 0.686717 13.7666 0.743393 13.7911 0.805625C14.2589 1.89443 14.4991 3.06744 14.4967 4.2525Z" fill="currentColor"/></svg>
                                Retreat
                            </button>
                            <!-- Seminar: open book / speech icon -->
                            <button 
                                type="button"
                                wire:click="setCategory('seminar')"
                                style="font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; display: flex; align-items: center; gap: 6px;"
                                class="px-3.5 py-1.5 rounded-full transition-all duration-200 <?php echo e($selectedCategory === 'seminar' ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-transparent text-[#6B5F56] hover:text-[#D87C2E]'); ?>"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="11" viewBox="0 0 15 11" fill="none"><path d="M7.99671 7.8575C8.78052 7.36932 9.38401 6.63913 9.71588 5.77742C10.0477 4.91571 10.0899 3.96936 9.83606 3.08153C9.58218 2.19371 9.04606 1.41273 8.30879 0.856736C7.57153 0.300745 6.67325 0 5.74984 0C4.82643 0 3.92814 0.300745 3.19088 0.856736C2.45362 1.41273 1.91749 2.19371 1.66362 3.08153C1.40974 3.96936 1.45193 4.91571 1.7838 5.77742C2.11566 6.63913 2.71915 7.36932 3.50296 7.8575C2.21234 8.28 1.05109 9.06938 0.117338 10.1806C0.0319712 10.2822 -0.00956708 10.4134 0.00186091 10.5456C0.0132889 10.6777 0.0767471 10.7999 0.178275 10.8853C0.279803 10.9707 0.411085 11.0122 0.54324 11.0008C0.675394 10.9894 0.797596 10.9259 0.882963 10.8244C2.13734 9.32688 3.86609 8.5025 5.74671 8.5025C7.62734 8.5025 9.35609 9.32688 10.6142 10.8244C10.6996 10.9259 10.8218 10.9894 10.9539 11.0008C11.0861 11.0122 11.2174 10.9707 11.3189 10.8853C11.4204 10.7999 11.4839 10.6777 11.4953 10.5456C11.5067 10.4134 11.4652 10.2822 11.3798 10.1806C10.4455 9.06938 9.28421 8.28 7.99671 7.8575ZM2.49671 4.2525C2.49671 3.60971 2.68732 2.98136 3.04444 2.4469C3.40155 1.91244 3.90913 1.49588 4.50299 1.24989C5.09685 1.00391 5.75032 0.939546 6.38076 1.06495C7.01119 1.19035 7.59029 1.49988 8.04481 1.9544C8.49933 2.40892 8.80886 2.98802 8.93427 3.61846C9.05967 4.24889 8.99531 4.90236 8.74932 5.49622C8.50334 6.09008 8.08678 6.59766 7.55232 6.95478C7.01786 7.31189 6.3895 7.5025 5.74671 7.5025C4.88506 7.50151 4.05899 7.15878 3.44971 6.5495C2.84043 5.94022 2.49771 5.11415 2.49671 4.2525ZM11.9567 1.6025C12.313 2.44055 12.4967 3.34185 12.4967 4.2525C12.4967 5.16315 12.313 6.06445 11.9567 6.9025C11.9182 6.99264 11.8541 7.06949 11.7724 7.12349C11.6906 7.1775 11.5947 7.20627 11.4967 7.20625C11.4139 7.20632 11.3325 7.18583 11.2596 7.14664C11.1867 7.10745 11.1246 7.05077 11.079 6.9817C11.0334 6.91262 11.0057 6.83331 10.9983 6.75087C10.9909 6.66844 11.0041 6.58546 11.0367 6.50938C11.3403 5.79568 11.4967 5.02807 11.4967 4.2525C11.4967 3.47693 11.3403 2.70932 11.0367 1.99562C10.9846 1.87363 10.983 1.73591 11.0325 1.61278C11.0819 1.48965 11.1782 1.39119 11.3001 1.33906C11.4221 1.28693 11.5599 1.2854 11.683 1.3348C11.8061 1.38421 11.9046 1.4805 11.9567 1.6025ZM14.4967 4.2525C14.4991 5.43756 14.2589 6.61057 13.7911 7.69938C13.7364 7.81738 13.6378 7.90941 13.5164 7.95594C13.3949 8.00247 13.2601 7.99984 13.1405 7.9486C13.021 7.89736 12.9261 7.80156 12.876 7.68151C12.8259 7.56146 12.8246 7.42663 12.8723 7.30563C13.2843 6.34047 13.4967 5.30191 13.4967 4.2525C13.4967 3.20309 13.2843 2.16453 12.8723 1.19937C12.8442 1.13869 12.8285 1.07297 12.8262 1.00612C12.8239 0.93926 12.8351 0.872625 12.859 0.810157C12.883 0.747689 12.9192 0.690659 12.9656 0.642443C13.0119 0.594227 13.0675 0.555806 13.129 0.529455C13.1905 0.503104 13.2566 0.489358 13.3235 0.489033C13.3904 0.488708 13.4567 0.501809 13.5184 0.527561C13.5802 0.553313 13.6361 0.591192 13.6829 0.638954C13.7298 0.686717 13.7666 0.743393 13.7911 0.805625C14.2589 1.89443 14.4991 3.06744 14.4967 4.2525Z" fill="currentColor"/></svg>
                                Seminar
                            </button>
                        </div>
                    </div>

                    <!-- Timeline Container (Dynamic Events) -->
                    <!-- padding-left increased from 80px to 100px to add breathing room between the dotted line and the cards -->
                   <div class="relative" style="padding-left: 100px;">
                        
    <!-- Vertical Timeline Line -->
    <div style="position: absolute; left: 74px; top: 16px; bottom: 0; width: 0; border-left: 2px dotted #D87C2E; opacity: 0.5;"></div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <?php
        $slug = \Illuminate\Support\Str::slug($event->title);
        $eventTitleKey = "site.home.events.{$slug}.title";
        $eventDescKey = "site.home.events.{$slug}.description";
        $eventTitle = Lang::has($eventTitleKey) ? __($eventTitleKey) : $event->title;
        $eventDesc = Lang::has($eventDescKey) ? __($eventDescKey) : $event->description;
        $eventUrl = route('events.show', $slug);
    ?>
    <div class="relative mb-12">
        <!-- Date Column -->
        <div style="position: absolute; left: -110px; top: 4px; display: flex; flex-direction: column; align-items: center; width: 64px;">
            <div style="background: #fff; border-radius: 8px; border: 1px solid rgba(216, 124, 46,0.15); box-shadow: 0 2px 10px rgba(0,0,0,0.03); padding: 8px; display: flex; flex-direction: column; align-items: center; width: 100%;">
                <span style="font-family: 'Inter', sans-serif; font-size: 9px; font-weight: 700; color: #8E7E73; text-transform: uppercase;"><?php echo e($event->event_date->format('D')); ?></span>
                <span style="font-family: 'Inter', sans-serif; font-size: 20px; font-weight: 700; color: #D87C2E; line-height: 1; margin-top: 4px;"><?php echo e($event->event_date->format('d')); ?></span>
            </div>
        </div>
        <!-- Circle: recalculated so it lands on the dotted line (which sits at 74px from the padding edge) regardless of the container's padding-left value: 74px - 100px = -26px -->
        <div style="position: absolute; left: calc(74px - 100px); top: 22px; width: 10px; height: 10px; border-radius: 50%; background: #D87C2E; border: 2px solid #FDFBF7; box-shadow: 0 1px 4px rgba(0,0,0,0.1); z-index: 10; transform: translateX(-50%);"></div>
        <!-- Event Card (Compact Horizontal Layout: Image Left, Text Right) -->
        <div class="bg-white rounded-xl p-3 sm:p-4 border border-[rgba(216, 124, 46,0.1)] shadow-[0_4px_24px_rgba(0,0,0,0.03)] hover:shadow-[0_8px_32px_rgba(216, 124, 46,0.06)] transition-all duration-300 flex flex-row items-center gap-3 sm:gap-4 cursor-pointer group" onclick="window.location.href='<?php echo e($eventUrl); ?>'">
            <!-- Left: Image Thumbnail -->
            <div class="relative w-24 sm:w-36 h-24 sm:h-28 rounded-lg overflow-hidden shrink-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->image_url): ?>
                    <img src="<?php echo e($event->image_url); ?>" alt="<?php echo e($eventTitle); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span style="position: absolute; top: 6px; left: 6px; background: #2C2520; color: #fff; font-family: 'Inter', sans-serif; font-size: 7px; sm:font-size: 8px; font-weight: 700; text-transform: uppercase; padding: 2px 6px; border-radius: 4px;"><?php echo e(ucfirst($event->category)); ?></span>
            </div>

            <!-- Right: Text & Details -->
            <div class="flex flex-col justify-between flex-grow min-w-0 py-0.5">
                <div>
                    <h4 style="font-family: 'Inter', sans-serif; font-size: 15px; sm:font-size: 17px; font-weight: 700; color: #2C2520;" class="group-hover:text-[#D87C2E] transition-colors duration-200 line-clamp-1"><?php echo e($eventTitle); ?></h4>
                    <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #8E7E73; margin-top: 2px; line-height: 1.4;" class="line-clamp-2"><?php echo e($eventDesc); ?></p>
                </div>
                <div class="flex items-center justify-between mt-2 flex-wrap gap-1.5">
                    <div style="display: flex; align-items: center; gap: 4px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 500; color: #6B5F56;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #D87C2E; flex-shrink: 0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span class="truncate max-w-[120px] sm:max-w-none"><?php echo e($event->location); ?></span>
                    </div>
                    <a href="<?php echo e($eventUrl); ?>" style="display: inline-flex; align-items: center; gap: 4px; font-family: 'Inter', sans-serif; font-size: 9px; sm:font-size: 10px; font-weight: 700; color: #D87C2E; text-decoration: none; text-transform: uppercase;" class="hover:gap-1.5 transition-all ml-auto">
                        <?php echo e(__('site.events.view_details')); ?>

                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    <div class="text-center py-12">
        <p style="font-family: 'Inter', sans-serif; font-size: 15px; color: #8E7E73;"><?php echo e(__('site.events.no_events')); ?></p>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>

                    <!-- View More Trigger -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalEventsCount > count($events)): ?>
                    <div class="flex justify-center mt-4 sm:mt-10">
                        <button 
                            wire:click="loadMoreEvents" 
                            type="button"
                            style="display: inline-flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.15em; color: #D87C2E; text-transform: uppercase; background: none; border: none; cursor: pointer; transition: color 0.3s;" 
                            onmouseover="this.style.color='#8E7E73'" 
                            onmouseout="this.style.color='#D87C2E'"
                        >
                            <?php echo e(__('site.events.view_more')); ?>

                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="flex justify-center mt-4 sm:mt-10">
                        <a href="/events" style="display: inline-flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.15em; color: #D87C2E; text-decoration: none; text-transform: uppercase; transition: color 0.3s;" onmouseover="this.style.color='#8E7E73'" onmouseout="this.style.color='#D87C2E'">
                            VIEW ALL EVENTS
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </div>
        </div>



    </section>

    <!-- ─── WISDOM LIBRARY SECTION ─── -->
    <section class="bg-[#FDFBF7] pt-0 sm:pt-4 pb-8 sm:pb-12 px-4 sm:px-6 md:px-12 lg:px-16 relative overflow-hidden">
        

        <div class="max-w-[1200px] mx-auto" x-data="{ activeFilter: 'all' }">
            <!-- Header & Filter Tabs Row -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-6 mt-2">
                <div >
                    <h2 class="font-['Cormorant_Garamond'] text-[36px] sm:text-[46px] leading-[1.3]">
                        <span class="font-bold text-[#2F2A26]"><?php echo e($t('Wisdom')); ?></span> <span class="font-medium italic text-[#D87C2E]"><?php echo e($t('Library')); ?></span>
                    </h2>
                    <p class="font-['Inter'] text-[16px] sm:text-[18px] text-[#2F2A26]/95 font-normal leading-[1.4] tracking-[0.18px] mt-3 max-w-lg">
                        <?php echo e($t('Explore recent talks, reflections, and teachings to guide your everyday life.')); ?>

                    </p>
                    
                    <!-- Quote block -->
                    <div class="flex items-start gap-2.5 mt-3 max-w-[320px]">
                        <span class="font-['Cormorant_Garamond'] italic text-[52px] sm:text-[60px] text-[#D87C2E] leading-none select-none -mt-1.5 sm:-mt-2.5">“</span>
                        <p class="font-['Cormorant_Garamond'] italic text-[20px] sm:text-[24px] font-semibold text-[#2F2A26] leading-snug tracking-[0.24px]">
                            <?php echo e($t('Wisdom is not just heard. It is lived, shared, and remembered.')); ?>

                        </p>
                    </div>
                </div>

                <!-- Filter Pills (Top Right) -->
                <div class="flex items-center bg-[#FAF6F0] p-1.5 rounded-full border border-[#EDE3D5]/80 self-start md:self-auto">
                    <button type="button" 
                        @click="activeFilter = (activeFilter === 'video' ? 'all' : 'video')" 
                        :class="(activeFilter === 'video' || activeFilter === 'all') ? 'bg-[#D87C2E] text-white shadow-sm' : 'text-[#5C5248] hover:text-[#D87C2E]'" 
                        class="inline-flex items-center gap-2 font-['Inter'] text-sm font-medium px-5 py-2 rounded-full transition-all">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="3"/><polygon points="10 8 16 12 10 16 10 8" fill="currentColor"/></svg>
                        <?php echo e($t('Video')); ?>

                    </button>
                    <span class="w-[1px] h-4 bg-black/15 mx-2"></span>
                    <button type="button" 
                        @click="activeFilter = (activeFilter === 'article' ? 'all' : 'article')" 
                        :class="activeFilter === 'article' ? 'bg-[#D87C2E] text-white shadow-sm' : 'text-[#5C5248] hover:text-[#D87C2E]'" 
                        class="inline-flex items-center gap-2 font-['Inter'] text-sm font-medium px-4 py-2 rounded-full transition-all">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <?php echo e($t('Articles')); ?>

                    </button>
                    <span class="w-[1px] h-4 bg-black/15 mx-2"></span>
                    <button type="button" 
                        @click="activeFilter = (activeFilter === 'audio' ? 'all' : 'audio')" 
                        :class="activeFilter === 'audio' ? 'bg-[#D87C2E] text-white shadow-sm' : 'text-[#5C5248] hover:text-[#D87C2E]'" 
                        class="inline-flex items-center gap-2 font-['Inter'] text-sm font-medium px-4 py-2 rounded-full transition-all">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                        <?php echo e($t('Audio')); ?>

                    </button>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                
                <!-- Left Featured Video Card (lg:col-span-6) -->
                <?php
                    $featuredUrl = route('media.detail', ['type' => 'retreat', 'index' => 0]);
                ?>
                <div x-show="activeFilter === 'all' || activeFilter === 'video'" x-transition class="lg:col-span-6 relative rounded-2xl overflow-hidden shadow-md min-h-[500px] sm:min-h-[520px] flex flex-col justify-end group cursor-pointer" onclick="window.location.href='<?php echo e($featuredUrl); ?>'">
                    <img src="<?php echo e(asset('images/herosection.png')); ?>" alt="<?php echo e($t('The Art of Inner Peace')); ?>" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1C1714]/95 via-[#1C1714]/40 to-transparent"></div>
                    
                    <!-- Play Button Center Overlay -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-white/90 text-[#D87C2E] shadow-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 pl-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="#D87C2E"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                        </div>
                    </div>

                    <!-- Text Overlay at Bottom -->
                    <div class="relative z-10 p-6 sm:p-9 text-white">
                        <h3 class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl font-semibold leading-tight mb-2.5 text-white" style="color: #ffffff !important;"><?php echo e($t('The Art of Inner Peace')); ?></h3>
                        <p class="font-['Inter'] text-sm text-white/80 line-clamp-2 mb-5 leading-relaxed" style="color: rgba(255,255,255,0.85) !important;"><?php echo e($t('A talk on cultivating stillness, clarity, and compassion in the midst of everyday life')); ?></p>
                        <div class="flex items-center gap-3.5 font-['Inter'] text-xs text-white/70">
                            <span class="inline-flex items-center gap-1.5">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                46 <?php echo e($t('min')); ?>

                            </span>
                            <span>|</span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?php echo e($t('Pharping')); ?>

                            </span>
                            <span>|</span>
                            <span><?php echo e($t('Talk')); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right Stack of 3 Cards (lg:col-span-6) -->
                <?php
                    $card1Url = route('media.detail', ['type' => 'retreat', 'index' => 1]);
                    $card2Url = route('blog.detail', 'buddhism-meets-analytical-psychology-union-of-mind-and-soul');
                    $card3Url = route('media.detail', ['type' => 'podcast', 'index' => 0]);
                ?>
                <div class="lg:col-span-6 flex flex-col justify-start gap-4 sm:gap-5 lg:-mt-20">
                    
                    <!-- Card 1: TALK -->
                    <div x-show="activeFilter === 'all' || activeFilter === 'video'" x-transition class="bg-white rounded-2xl p-3 sm:p-5 border border-black/5 shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3.5 sm:gap-5 group cursor-pointer" onclick="window.location.href='<?php echo e($card1Url); ?>'">
                        <div class="relative w-28 h-24 sm:w-56 sm:h-36 rounded-xl overflow-hidden shrink-0">
                            <img src="<?php echo e(asset('images/1f8297117b100016290e9021f6a4c9d06f5ec7c7.png')); ?>" alt="<?php echo e($t('From Stressful to Mindful')); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-black/25 flex items-center justify-center">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#D87C2E] flex items-center justify-center shadow-md pl-0.5">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#D87C2E" class="sm:w-4 sm:h-4"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col justify-between flex-grow py-0.5 pr-1 min-h-[96px] sm:min-h-[116px]">
                            <div>
                                <span class="font-['Inter'] text-[10px] sm:text-[11px] font-bold text-[#D87C2E] tracking-widest uppercase block mb-1 sm:mb-1.5"><?php echo e($t('TALK')); ?></span>
                                <h4 class="font-['Cormorant_Garamond'] text-base sm:text-2xl font-semibold text-[#2C2520] group-hover:text-[#D87C2E] transition-colors leading-snug line-clamp-2"><?php echo e($t('From Stressful to Mindful: 3 Simple Practices')); ?></h4>
                            </div>
                            <div class="flex items-center justify-between mt-2 sm:mt-3 font-['Inter'] text-[11px] sm:text-xs text-[#8E7E73]">
                                <span class="inline-flex items-center gap-1 sm:gap-1.5">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="sm:w-3.5 sm:h-3.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    46 <?php echo e($t('min')); ?>

                                </span>
                                <a href="<?php echo e($card1Url); ?>" class="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase group-hover:gap-1.5 transition-all">
                                    <?php echo e($t('WATCH')); ?>

                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="sm:w-3 sm:h-3"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: ARTICLE -->
                    <div x-show="activeFilter === 'all' || activeFilter === 'article'" x-transition class="bg-white rounded-2xl p-3 sm:p-5 border border-black/5 shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3.5 sm:gap-5 group cursor-pointer" onclick="window.location.href='<?php echo e($card2Url); ?>'">
                        <div class="relative w-28 h-24 sm:w-56 sm:h-36 rounded-xl overflow-hidden shrink-0">
                            <img src="<?php echo e(asset('images/5e4e2f3e8e88a378c02fabbcdd46248667d5cf23.png')); ?>" alt="<?php echo e($t('Finding Happiness in Worries')); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-black/25 flex items-center justify-center">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#D87C2E] flex items-center justify-center shadow-md">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" stroke-width="2.5" class="sm:w-4 sm:h-4"><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="18" x2="16" y2="18"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col justify-between flex-grow py-0.5 pr-1 min-h-[96px] sm:min-h-[116px]">
                            <div>
                                <span class="font-['Inter'] text-[10px] sm:text-[11px] font-bold text-[#D87C2E] tracking-widest uppercase block mb-1 sm:mb-1.5"><?php echo e($t('ARTICLE')); ?></span>
                                <h4 class="font-['Cormorant_Garamond'] text-base sm:text-2xl font-semibold text-[#2C2520] group-hover:text-[#D87C2E] transition-colors leading-snug line-clamp-2"><?php echo e($t('10 Root Downfalls You Have Never Heard Of')); ?></h4>
                            </div>
                            <div class="flex items-center justify-between mt-2 sm:mt-3 font-['Inter'] text-[11px] sm:text-xs text-[#8E7E73]">
                                <span class="inline-flex items-center gap-1 sm:gap-1.5">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="sm:w-3.5 sm:h-3.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    7 <?php echo e($t('min')); ?>

                                </span>
                                <a href="<?php echo e($card2Url); ?>" class="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase group-hover:gap-1.5 transition-all">
                                    <?php echo e($t('READ')); ?>

                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="sm:w-3 sm:h-3"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: AUDIO -->
                    <div x-show="activeFilter === 'all' || activeFilter === 'audio'" x-transition class="bg-white rounded-2xl p-3 sm:p-5 border border-black/5 shadow-sm hover:shadow-md transition-all duration-300 flex items-center gap-3.5 sm:gap-5 group cursor-pointer" onclick="window.location.href='<?php echo e($card3Url); ?>'">
                        <div class="relative w-28 h-24 sm:w-56 sm:h-36 rounded-xl overflow-hidden shrink-0">
                            <img src="<?php echo e(asset('images/97042f77cf19751f9b66c4e64ee708a703a355dc.png')); ?>" alt="<?php echo e($t('Compassion in Everyday Choices')); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-black/25 flex items-center justify-center">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#D87C2E] flex items-center justify-center shadow-md">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" stroke-width="2" class="sm:w-4 sm:h-4"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col justify-between flex-grow py-0.5 pr-1 min-h-[96px] sm:min-h-[116px]">
                            <div>
                                <span class="font-['Inter'] text-[10px] sm:text-[11px] font-bold text-[#D87C2E] tracking-widest uppercase block mb-1 sm:mb-1.5"><?php echo e($t('AUDIO')); ?></span>
                                <h4 class="font-['Cormorant_Garamond'] text-base sm:text-2xl font-semibold text-[#2C2520] group-hover:text-[#D87C2E] transition-colors leading-snug line-clamp-2"><?php echo e($t('Compassion in Everyday Choices')); ?></h4>
                            </div>
                            <div class="flex items-center justify-between mt-2 sm:mt-3 font-['Inter'] text-[11px] sm:text-xs text-[#8E7E73]">
                                <span class="inline-flex items-center gap-1 sm:gap-1.5">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="sm:w-3.5 sm:h-3.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    24 <?php echo e($t('min')); ?>

                                </span>
                                <a href="<?php echo e($card3Url); ?>" class="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-[#D87C2E] tracking-wider uppercase group-hover:gap-1.5 transition-all">
                                    <?php echo e($t('LISTEN')); ?>

                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="sm:w-3 sm:h-3"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Dive Deeper Banner -->
    <section class="bg-[#FDFBF7] px-4 sm:px-6 md:px-12 lg:px-16 pb-8 sm:pb-12 mt-4">
        <div class="max-w-[1000px] mx-auto relative rounded-3xl overflow-hidden shadow-sm h-[160px] flex flex-col md:flex-row items-center justify-between px-8 md:px-16 py-8">
            <!-- Background Image -->
            <img src="<?php echo e(asset('images/dive.png')); ?>" alt="Dive deeper" class="absolute inset-0 w-full h-full object-cover z-0" style="opacity: 0.55; filter: blur(4px); transform: scale(1.05);" />
            <!-- Soft cream overlay for airy look -->
            <div class="absolute inset-0 z-0" style="background: rgba(253,251,247,0.45);"></div>
            
            <!-- Banner Content -->
            <div class="relative z-10 max-w-lg mb-6 md:mb-0 md:pl-24">
                <p style="font-family: 'Cormorant Garamond', serif; font-size: clamp(20px, 2.5vw, 24px); font-weight: 500; font-style: italic; color: #2C2520; line-height: 1.3;">
                    <?php echo e($getSetting('dive_banner_text', 'Dive deeper into a timeless collection of wisdom for the heart and mind')); ?>

                </p>
            </div>
            <div class="relative z-10 shrink-0">
                <a href="/blogs" style="display: inline-flex; align-items: center; gap: 8px; px: 24px; height: 44px; border-radius: 22px; border: 1.5px solid rgba(216, 124, 46,0.4); background: rgba(253,251,247,0.8); backdrop-filter: blur(4px); font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; color: #D87C2E; text-decoration: none; text-transform: uppercase; transition: all 0.3s; padding: 0 24px;" onmouseover="this.style.backgroundColor='#D87C2E'; this.style.color='#FFF'" onmouseout="this.style.backgroundColor='rgba(253,251,247,0.8)'; this.style.color='#D87C2E'">
                    <?php echo e($getSetting('dive_banner_button_text', 'Explore All Content')); ?>

                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </div>
    </section>



    
    <section class="relative overflow-hidden bg-[#FDFBF7] py-8 sm:py-12 lg:py-16 px-4 sm:px-6 md:px-12 lg:px-16">

        
        <div class="absolute inset-0 pointer-events-none select-none">
            
            <div class="absolute left-0 top-0 h-full" style="width: 42%; overflow: hidden;">
                <img src="<?php echo e(asset('images/first.png')); ?>" alt="" class="absolute h-full object-cover" style="right: 0; top: 0; width: 100%; object-position: right center; filter: saturate(0.85) blur(2px); transform: scale(1.05);" />
                <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(253,251,247,0) 0%, rgba(253,251,247,0.75) 65%, #FDFBF7 100%);"></div>
            </div>
            
            <div class="absolute right-0 top-0 h-full" style="width: 42%; overflow: hidden;">
                <img src="<?php echo e(asset('images/first.png')); ?>" alt="" class="absolute h-full object-cover" style="left: 0; top: 0; width: 100%; object-position: left center; filter: saturate(0.85) blur(2px); transform: scale(1.05);" />
                <div class="absolute inset-0" style="background: linear-gradient(to left, rgba(253,251,247,0) 0%, rgba(253,251,247,0.75) 65%, #FDFBF7 100%);"></div>
            </div>
            
            <div class="absolute top-0 left-0 w-full" style="height: 100px; background: linear-gradient(to bottom, #FDFBF7 0%, rgba(253,251,247,0) 100%); z-index: 2;"></div>
            
            <div class="absolute bottom-0 left-0 w-full" style="height: 100px; background: linear-gradient(to top, #FDFBF7 0%, rgba(253,251,247,0) 100%); z-index: 2;"></div>
        </div>

        
        <div class="relative z-10 max-w-lg mx-auto text-center" style="padding: 10px 0;">

            
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(34px, 4.5vw, 44px); font-weight: 400; color: #2C2520; line-height: 1.2; margin-bottom: 12px; letter-spacing: 0.01em;">
                <?php echo e($getSetting('newsletter_heading', 'Stay Connected')); ?>

            </h2>

            
            <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 400; line-height: 1.6; color: #5D534C; margin-bottom: 32px; max-width: 320px; margin-left: auto; margin-right: auto;">
                <?php echo e($getSetting('newsletter_subheading', 'Walk the path with us, wherever you are.')); ?>

            </p>

            
            <form wire:submit.prevent="subscribe" style="display: flex; flex-direction: column; align-items: center; gap: 14px; width: 100%; max-width: 380px; margin: 0 auto 12px;">
                <div style="width: 100%;">
                    <input
                        type="email"
                        wire:model="email"
                        placeholder="<?php echo e(__('site.newsletter.email_placeholder')); ?>"
                        style="width: 100%; padding: 15px 20px; border-radius: 14px; border: 1px solid rgba(44, 37, 32, 0.25); background: #fff; font-family: 'Inter', sans-serif; font-size: 14px; color: #2C2520; outline: none; transition: border-color 0.3s;"
                        onfocus="this.style.borderColor='#D87C2E'"
                        onblur="this.style.borderColor='rgba(44, 37, 32, 0.25)'"
                    />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #DC2626; text-align: left; margin-top: 6px; padding-left: 4px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($subscribed): ?>
                    <div style="width: 100%; padding: 12px 16px; border-radius: 12px; background: #ECFDF5; border: 1px solid #10B981; color: #065F46; font-family: 'Inter', sans-serif; font-size: 13px; text-align: center;">
                        <?php echo e($subscribeMessage); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <button
                    type="submit"
                    style="width: 100%; padding: 15px 20px; border-radius: 14px; border: none; background: #D87C2E; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: #fff; text-transform: uppercase; cursor: pointer; transition: background 0.3s;"
                    onmouseover="this.style.background='#A8672D'"
                    onmouseout="this.style.background='#D87C2E'"
                >
                    <span wire:loading.remove wire:target="subscribe">
                        <?php echo e($getSetting('newsletter_button_text', 'JOIN THE JOURNEY')); ?>

                    </span>
                    <span wire:loading wire:target="subscribe">
                        ...
                    </span>
                </button>
            </form>

            
            <p style="font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 400; color: #8E7E73; font-style: italic; margin-top: 14px; margin-bottom: 32px;">
                <?php echo e($getSetting('newsletter_disclaimer', 'Only thoughtful updates. No clutter.')); ?>

            </p>

            
            <div style="display: flex; align-items: center; justify-content: center; gap: 12px; flex-wrap: wrap; max-width: 360px; margin: 0 auto;">
                <a href="<?php echo e($settings['social_youtube'] ?? '#'); ?>" target="_blank" rel="noopener noreferrer" style="display: flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: #3D3530; text-decoration: none; padding: 4px 0; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#3D3530'">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                    <?php echo e(__('site.newsletter.youtube')); ?>

                </a>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="color: rgba(44, 37, 32, 0.15); font-size: 14px; user-select: none;">|</span>
                    <a href="<?php echo e($settings['social_facebook'] ?? '#'); ?>" target="_blank" rel="noopener noreferrer" style="display: flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: #3D3530; text-decoration: none; padding: 4px 0; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#3D3530'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        <?php echo e(__('site.newsletter.facebook')); ?>

                    </a>
                </div>
            </div>
        </div>
    </section>

    
    <div class="bg-[#FDFBF7]" style="height: 0px;"></div>

    
    <section class="relative overflow-hidden" style="min-height: 55vh; display: flex; align-items: center; justify-content: center;">

        
        <div class="absolute inset-0">
            <img
                src="<?php echo e($settings['quote_question_everything_image'] ?? asset('images/second.png')); ?>"
                alt="Temple at golden sunset"
                class="w-full h-full object-cover"
                style="object-position: center 40%;"
            />
            
            <div class="absolute inset-0" style="background: linear-gradient(to bottom, #FDFBF7 0%, rgba(253,251,247,0.55) 18%, rgba(253,251,247,0) 35%, rgba(253,251,247,0) 70%, rgba(253,251,247,0.65) 100%);"></div>
            <div class="absolute inset-0" style="background: radial-gradient(55% 80% at 50% 55%, rgba(253,251,247,0.85) 0%, rgba(253,251,247,0.4) 55%, rgba(253,251,247,0) 100%);"></div>
        </div>

        
        <div class="relative z-10 text-center px-4 py-8 sm:py-16" style="max-width: 680px; margin: 0 auto;">



            
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(36px, 5.5vw, 58px); font-weight: 500; font-style: italic; color: #2C2520; line-height: 1.25; margin-bottom: 0; letter-spacing: 0.01em;">
                <?php echo e($getSetting('quote_question_everything_title', 'Question Everything!')); ?>

            </h2>
            <p style="font-family: 'Cormorant Garamond', serif; font-size: clamp(28px, 4vw, 46px); font-weight: 400; font-style: italic; color: #2C2520; line-height: 1.3; margin-bottom: 0; letter-spacing: 0.01em;">
                <?php
                    $line2 = $getSetting('quote_question_everything_line2', 'you will find your truth');
                    $line2 = str_replace('find your truth', '<span style="color: #D87C2E; font-style: italic;">find your truth</span>', e($line2));
                    $line2 = str_replace('找到自己的真理', '<span style="color: #D87C2E; font-style: italic;">找到自己的真理</span>', $line2);
                ?>
                <?php echo $line2; ?>

            </p>
            <p style="font-family: 'Cormorant Garamond', serif; font-size: clamp(26px, 3.8vw, 44px); font-weight: 400; font-style: italic; color: #2C2520; line-height: 1.3; margin-bottom: 32px; letter-spacing: 0.01em;">
                <?php echo e($getSetting('quote_question_everything_line3', 'and then live it')); ?>

            </p>

            
            <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 18px;">
                <div style="width: 36px; height: 1px; background: linear-gradient(to right, transparent, #D87C2E);"></div>
                <div style="width: 20px; height: 1px; background: #D87C2E; opacity: 0.6;"></div>
                <div style="width: 36px; height: 1px; background: linear-gradient(to left, transparent, #D87C2E);"></div>
            </div>

            
            <p style="font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 400; font-style: italic; color: #D87C2E; letter-spacing: 0.04em;">
                <?php echo e($getSetting('quote_question_everything_author', 'Chogyal Rinpoche')); ?>

            </p>
        </div>
    </section>

    

</div><?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/components/hero.blade.php ENDPATH**/ ?>