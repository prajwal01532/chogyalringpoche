<?php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.home.{$key}";
        if (App::getLocale() === 'zh' && Lang::has($transKey)) {
            return __($transKey);
        }
        return $settings[$key] ?? $default;
    };
?>

<footer class="relative bg-[#FDFBF7] pt-5 sm:pt-16 pb-6 sm:pb-16 px-4 md:px-20 border-t border-t-gray-100">
    <div class="max-w-[1200px] mx-auto">
        <!-- Main Content Layout -->
        <div class="flex flex-col lg:flex-row justify-between items-start gap-6 sm:gap-10 lg:gap-8">

            <!-- Left Column: Logo & Heading -->
            <div class="w-full lg:w-[380px] shrink-0">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(26px, 3.5vw, 32px); font-weight: 500; color: #2C2520; line-height: 1.25;" class="mb-2 sm:mb-4">
                    <?php echo e($getSetting('footer_heading', 'Walking the path together')); ?>

                </h3>
                <div style="width: 80px; height: 1.5px; background: linear-gradient(to right, #D87C2E, transparent);" class="mb-3 sm:mb-7"></div>
                <p style="font-family: 'Inter', sans-serif; font-size: 14px; line-height: 1.6; color: #6B5F56; margin: 0; max-width: 320px;">
                    <?php echo e($getSetting('footer_text', 'Through wisdom and compassion in action, we aspire to create a more mindful, kind and awakened world.')); ?>

                </p>
            </div>

            <!-- Right Columns Container (List of Content) -->
            <!-- Responsive: stacked on mobile/tablet, flex row on desktop -->
            <div class="w-full lg:w-auto flex flex-col sm:flex-row lg:flex-row items-stretch gap-5 sm:gap-4 lg:gap-0">
                
                <!-- Column 1: EXPLORE -->
                <div class="flex items-stretch w-full lg:w-auto">
                    <!-- Vertical separator line (Visible on lg+) -->
                    <div class="hidden lg:block w-[1px] bg-[rgba(216,124,46,0.15)] self-stretch"></div>
                    <div class="w-full lg:w-auto lg:pl-10 lg:pr-10">
                        <h4 style="font-family: 'Inter', sans-serif; font-size: 13px; sm:font-size: 14px; font-weight: 600; letter-spacing: 0.05em; color: #D87C2E; text-transform: uppercase;" class="mb-2 sm:mb-5"><?php echo e(__('site.footer.explore')); ?></h4>
                        <ul class="flex flex-col gap-2 sm:gap-3.5" style="list-style: none; margin: 0; padding: 0;">
                            <li><a href="/about" style="font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'"><?php echo e(__('site.footer.about')); ?></a></li>
                            <li><a href="/events" style="font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'"><?php echo e(__('site.footer.events')); ?></a></li>
                            <li><a href="/project" style="font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'"><?php echo e(__('site.footer.projects_link')); ?></a></li>
                            <li><a href="/blogs" style="font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'"><?php echo e(__('site.footer.media')); ?></a></li>
                        </ul>
                    </div>
                </div>

                <!-- Column 2: CONTACT US -->
                <div class="flex items-stretch w-full lg:w-auto">
                    <!-- Vertical separator line (Visible on lg+) -->
                    <div class="hidden lg:block w-[1px] bg-[rgba(216,124,46,0.15)] self-stretch"></div>
                    <div class="w-full lg:w-auto lg:pl-10 lg:pr-10">
                        <h4 style="font-family: 'Inter', sans-serif; font-size: 13px; sm:font-size: 14px; font-weight: 600; letter-spacing: 0.05em; color: #D87C2E; text-transform: uppercase;" class="mb-2 sm:mb-5">Contact Us</h4>
                        <ul class="flex flex-col gap-2 sm:gap-3.5" style="list-style: none; margin: 0; padding: 0;">
                            <li style="font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A; display: flex; items-center; gap: 8px;">
                                <svg class="w-4 h-4 text-[#D87C2E] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                <span>Swayambhu - 15 Kathmandu, Nepal</span>
                            </li>
                            <li style="font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A;">
                                <a href="tel:+9779851032874" style="display: flex; align-items: center; gap: 8px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'">
                                    <svg class="w-4 h-4 text-[#D87C2E] shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                    <span>+977-9851032874</span>
                                </a>
                            </li>
                            <li style="font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A;">
                                <a href="mailto:office@biainstitute.org" style="display: flex; align-items: center; gap: 8px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'">
                                    <svg class="w-4 h-4 text-[#D87C2E] shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                    <span>info@chogyal-rinpoche-association.org</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Column 3: Follow -->
                <div class="flex items-stretch w-full lg:w-auto">
                    <!-- Vertical separator line (Visible on lg+) -->
                    <div class="hidden lg:block w-[1px] bg-[rgba(216,124,46,0.15)] self-stretch"></div>
                    <div class="w-full lg:w-auto lg:pl-10">
                        <h4 style="font-family: 'Inter', sans-serif; font-size: 13px; sm:font-size: 14px; font-weight: 600; letter-spacing: 0.05em; color: #D87C2E; text-transform: uppercase;" class="mb-2 sm:mb-5"><?php echo e(__('site.footer.follow')); ?></h4>
                        <ul class="flex flex-col gap-2 sm:gap-3.5" style="list-style: none; margin: 0; padding: 0;">
                            <li>
                                <a href="<?php echo e(!empty($settings['social_youtube']) ? $settings['social_youtube'] : 'https://www.youtube.com/@ChogyalRinpoche'); ?>" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 10px; font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                                    <?php echo e(__('site.footer.youtube')); ?>

                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(!empty($settings['social_facebook']) ? $settings['social_facebook'] : 'https://www.facebook.com/ChogyalRinpocheOfficial'); ?>" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 10px; font-family: 'Inter', sans-serif; font-size: 14px; color: #5B524A; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#D87C2E'" onmouseout="this.style.color='#5B524A'">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><circle cx="12" cy="12" r="10"/><path d="M14.25 12h-1.5v4.5H11.25V12h-1v-2h1V8.75c0-1.25.75-2 2-2h1.5v2h-1c-.5 0-.75.25-.75.75V10h1.75z"/></svg>
                                    <?php echo e(__('site.footer.facebook')); ?>

                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>

        <!-- Bottom copyright + credits + decorative divider -->
        <div class="mt-6 sm:mt-16 text-center">
            <p style="font-family: 'Inter', sans-serif; font-size: 13px; color: #8A7860;" class="mb-2 sm:mb-5">
                <?php echo e(__('site.footer.copyright')); ?>

            </p>
            <div style="width: 160px; height: 1px; background: linear-gradient(to right, transparent, #D87C2E 50%, transparent 100%); margin: 0 auto;" class="mb-2.5 sm:mb-4"></div>
            <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #7E7367; margin: 0;">
                Designed and Developed by <a href="https://www.quarkinfotech.com/" target="_blank" rel="noopener noreferrer" style="color: #D87C2E; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; transition: color 0.2s;" onmouseover="this.style.color='#C36720'" onmouseout="this.style.color='#D87C2E'">Quark Infotech</a>
            </p>
        </div>
    </div>
</footer>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/components/footer.blade.php ENDPATH**/ ?>