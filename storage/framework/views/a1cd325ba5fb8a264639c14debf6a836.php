<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $mediaItem->title,'description' => $mediaItem->description]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($mediaItem->title),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($mediaItem->description)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<style>
.detail-hero { background: linear-gradient(135deg, #FBF6EF 0%, #EDE3D5 50%, #F5EDE0 100%); }
.section-label { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.2em; color: #D87C2E; text-transform: uppercase; }
.section-heading { font-family: 'Cormorant Garamond', serif; font-weight: 700; color: #2C2520; line-height: 1.15; }
.body-text { font-family: 'Inter', sans-serif; font-weight: 400; color: #5B524A; line-height: 1.8; }
.orange-divider { width: 50px; height: 2px; background: linear-gradient(to right, #D87C2E, rgba(216,124,46,0.2)); }
.player-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(44,37,32,0.06);
    box-shadow: 0 15px 40px rgba(44,37,32,0.03);
}
.sidebar-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 500;
    color: #5B524A;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}
.sidebar-link:hover {
    background: #FFFBF7;
    color: #D87C2E;
    border-color: rgba(216,124,46,0.15);
    padding-left: 20px;
}
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Inter', sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.1em;
    color: #5B524A;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.3s ease;
}
.back-btn:hover {
    color: #D87C2E;
    gap: 12px;
}
.bar {
    width: 3px;
    height: 100%;
    background-color: #D87C2E;
    border-radius: 3px;
    transition: height 0.15s ease-in-out;
}
</style>

<!-- ─── DETAIL HERO ─── -->
<section class="detail-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"></div>
    <div class="relative z-10 max-w-5xl mx-auto">
        <div class="mb-3">
            <a href="<?php echo e(route('media')); ?>" class="back-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Media
            </a>
        </div>
        <p class="section-label mb-1.5"><?php echo e($mediaItem->type_label); ?></p>
        <h1 class="section-heading text-3xl sm:text-4xl lg:text-5xl mb-3"><?php echo e($mediaItem->title); ?></h1>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($mediaItem->place) || isset($mediaItem->kind)): ?>
            <p class="body-text text-sm italic text-[#D87C2E] max-w-3xl">
                Recorded at <?php echo e($mediaItem->place); ?> &bull; Category: <?php echo e($mediaItem->kind); ?>

            </p>
        <?php else: ?>
            <p class="body-text text-sm italic text-[#D87C2E] max-w-3xl">
                Featured Audio &bull; Duration: <?php echo e($mediaItem->duration); ?>

            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>

<!-- ─── MAIN CONTENT ─── -->
<section class="bg-[#FDFBF7] pt-8 sm:pt-10 pb-16 sm:pb-20 px-4 sm:px-6 lg:px-8" x-data="{ 
    isPlaying: false, 
    progress: 30, 
    volume: 80, 
    currentTime: '10:14', 
    duration: '<?php echo e($mediaItem->duration); ?>',
    togglePlay() {
        this.isPlaying = !this.isPlaying;
        let audio = this.$refs.audioPlayer;
        let video = this.$refs.videoPlayer;
        if (audio) {
            if (this.isPlaying) audio.play();
            else audio.pause();
        }
        if (video) {
            if (this.isPlaying) video.play();
            else video.pause();
        }
    },
    updateProgress() {
        let media = this.$refs.audioPlayer || this.$refs.videoPlayer;
        if (media) {
            this.progress = (media.currentTime / media.duration) * 100;
            this.currentTime = this.formatTime(media.currentTime);
        }
    },
    setVolume() {
        let media = this.$refs.audioPlayer || this.$refs.videoPlayer;
        if (media) {
            media.volume = this.volume / 100;
        }
    },
    seek(e) {
        let media = this.$refs.audioPlayer || this.$refs.videoPlayer;
        if (media) {
            let rect = e.currentTarget.getBoundingClientRect();
            let clickX = e.clientX - rect.left;
            let width = rect.width;
            media.currentTime = (clickX / width) * media.duration;
        }
    },
    formatTime(seconds) {
        let m = Math.floor(seconds / 60);
        let s = Math.floor(seconds % 60);
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    }
}">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- LEFT COLUMN: MEDIA PLAYER & DESCRIPTION -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- PLAYER CARD -->
                <div class="player-card p-6 sm:p-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($mediaItem->youtube_id)): ?>
                        <!-- YOUTUBE VIDEO PLAYER -->
                        <div class="relative rounded-xl overflow-hidden aspect-video bg-black shadow-2xl border border-[#D87C2E]/20">
                            <iframe 
                                class="w-full h-full" 
                                src="https://www.youtube.com/embed/<?php echo e($mediaItem->youtube_id); ?>?autoplay=0&rel=0&modestbranding=1" 
                                title="<?php echo e($mediaItem->title); ?>" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen>
                            </iframe>
                        </div>
                    <?php elseif($mediaItem->type === 'retreat'): ?>
                        <!-- VIDEO PLAYER -->
                        <div class="relative rounded-xl overflow-hidden aspect-video bg-black shadow-inner">
                            <video x-ref="videoPlayer" @timeupdate="updateProgress" @ended="isPlaying = false" class="w-full h-full object-cover">
                                <source src="<?php echo e($mediaItem->video_url); ?>" type="video/mp4">
                            </video>
                            
                            <!-- Cover overlay when not playing -->
                            <div x-show="!isPlaying" class="absolute inset-0 flex items-center justify-center bg-black/40">
                                <img src="<?php echo e(asset('images/' . $mediaItem->image)); ?>" class="absolute inset-0 w-full h-full object-cover opacity-60 pointer-events-none" alt="" />
                                <button @click="togglePlay" class="relative z-10 w-20 h-20 rounded-full bg-white/95 flex items-center justify-center text-[#D87C2E] shadow-2xl hover:scale-105 transition duration-300">
                                    <svg class="w-8 h-8 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- AUDIO PLAYER -->
                        <audio x-ref="audioPlayer" @timeupdate="updateProgress" @ended="isPlaying = false" @loadedmetadata="duration = formatTime($el.duration)">
                            <source src="<?php echo e($mediaItem->audio_url); ?>" type="audio/mp3">
                        </audio>
                        
                        <div class="flex flex-col sm:flex-row items-center gap-8">
                            <!-- Album Art -->
                            <div class="w-40 h-40 rounded-2xl overflow-hidden shadow-md shrink-0 relative group">
                                <img src="<?php echo e(asset($mediaItem->image)); ?>" class="w-full h-full object-cover" alt="<?php echo e($mediaItem->title); ?>" />
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/25 transition"></div>
                            </div>
                            
                            <!-- Controls and Visualizer -->
                            <div class="flex-grow w-full space-y-5">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#D87C2E]"><?php echo e($mediaItem->type_label); ?></span>
                                    <h3 class="font-serif text-2xl font-bold text-[#2C2520] mt-1"><?php echo e($mediaItem->title); ?></h3>
                                    <p class="text-xs text-[#7E7367] mt-0.5">By Chogyal Rinpoche</p>
                                </div>
                                
                                <!-- Audio Bouncing Bars Visualizer -->
                                <div class="flex items-end gap-[3px] h-8 w-full border-b border-[#2C2520]/5 pb-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i < 30; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <span class="bar" :style="'height: ' + (isPlaying ? (Math.sin(progress + <?php echo e($i); ?>) * 15 + 20) : 5) + 'px'"></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                                
                                <!-- Control Row -->
                                <div class="flex items-center gap-4">
                                    <!-- Play/Pause -->
                                    <button @click="togglePlay" class="w-12 h-12 rounded-full bg-[#D87C2E] text-white flex items-center justify-center hover:bg-[#C36720] transition shadow-md">
                                        <template x-if="!isPlaying">
                                            <svg class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </template>
                                        <template x-if="isPlaying">
                                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M6 5h4v14H6zM14 5h4v14h-4z"/></svg>
                                        </template>
                                    </button>
                                    
                                    <!-- Skip Backward 10s -->
                                    <button @click="let media = $refs.audioPlayer; if(media) media.currentTime = Math.max(0, media.currentTime - 10);" class="text-[#7E7367] hover:text-[#D87C2E] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0019 16V8a1 1 0 00-1.6-.8l-5.334 4zM4.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0011 16V8a1 1 0 00-1.6-.8l-5.334 4z"/></svg>
                                    </button>
                                    
                                    <!-- Skip Forward 10s -->
                                    <button @click="let media = $refs.audioPlayer; if(media) media.currentTime = Math.min(media.duration, media.currentTime + 10);" class="text-[#7E7367] hover:text-[#D87C2E] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.934 12.8a1 1 0 000-1.6l-5.334-4a1 1 0 00-1.6.8v8a1 1 0 001.6.8l5.334-4zm8 0a1 1 0 000-1.6l-5.334-4a1 1 0 00-1.6.8v8a1 1 0 001.6.8l5.334-4z"/></svg>
                                    </button>
                                    
                                    <!-- Volume Icon + Slider -->
                                    <div class="flex items-center gap-2 ml-auto">
                                        <svg class="w-4 h-4 text-[#7E7367]" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                                        <input type="range" min="0" max="100" x-model="volume" @input="setVolume" class="w-20 h-1 accent-[#D87C2E]" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <!-- Progress Bar & Timing Row -->
                    <div class="mt-6 space-y-2">
                        <div class="relative w-full h-1.5 bg-[#2C2520]/10 rounded-full cursor-pointer" @click="seek">
                            <div class="absolute top-0 left-0 h-full bg-[#D87C2E] rounded-full" :style="'width: ' + progress + '%'"></div>
                        </div>
                        <div class="flex justify-between text-[11px] text-[#7E7367] font-semibold">
                            <span x-text="currentTime">10:14</span>
                            <span x-text="duration"><?php echo e($mediaItem->duration); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="space-y-6">
                    <h2 class="font-cormorant text-3xl font-bold text-[#2C2520] mb-2">About the Teaching</h2>
                    <div class="orange-divider mb-6"></div>
                    <p class="body-text text-base leading-relaxed">
                        <?php echo e($mediaItem->description); ?>

                    </p>
                    <p class="body-text text-base leading-relaxed">
                        Through these series of talks, Chogyal Rinpoche shares practical, non-sectarian instruction on transforming daily experience into a dynamic spiritual practice. By understanding the nature of awareness and stabilizing our minds, we can develop genuine inner peace, emotional resilience, and active compassion.
                    </p>
                </div>
            </div>

            <!-- RIGHT COLUMN: SIDEBAR -->
            <div class="space-y-8 lg:sticky lg:top-[100px] h-fit">
                <!-- Share/Action Card -->
                <div class="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] p-6 shadow-sm">
                    <h3 class="font-cormorant text-2xl font-bold text-[#2C2520] mb-4">Actions</h3>
                    <hr class="border-[#EDE3D5] mb-4"/>
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($mediaItem->youtube_id)): ?>
                            <a href="https://www.youtube.com/watch?v=<?php echo e($mediaItem->youtube_id); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 p-3 bg-[#FF0000] text-white rounded-xl font-semibold text-xs uppercase tracking-wider hover:bg-[#CC0000] transition duration-300 shadow-md">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                Watch on YouTube
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e($mediaItem->type === 'retreat' ? $mediaItem->video_url : $mediaItem->audio_url); ?>" download class="flex items-center justify-center gap-2 p-3 bg-[#D87C2E] text-white rounded-xl font-semibold text-xs uppercase tracking-wider hover:bg-[#C36720] transition duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v13m0 0l-4-4m4 4l4-4M5 19h14"/></svg>
                                Download Offline
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <a href="https://www.youtube.com/channel/UC7mMz8PMEUMsERZXd3dnaRA" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-center gap-2 p-3 border border-[#2C2520]/20 text-[#2C2520] rounded-xl font-semibold text-xs uppercase tracking-wider hover:border-[#D87C2E] hover:text-[#D87C2E] transition duration-300">
                            <svg class="w-4 h-4 fill-current text-[#FF0000]" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            Visit Channel
                        </a>
                    </div>
                </div>

                <!-- Navigation Sidebar -->
                <div class="space-y-3">
                    <h4 class="font-cormorant text-xl font-bold text-[#2C2520] px-4">Other Teachings</h4>
                    <div class="flex flex-col gap-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $relatedMedia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <a href="<?php echo e($other->url); ?>" class="sidebar-link group">
                                <img src="<?php echo e(asset($other->image)); ?>" class="w-10 h-10 rounded-md object-cover flex-none" alt="" />
                                <div class="truncate flex-grow">
                                    <span class="block truncate font-semibold text-sm group-hover:text-[#D87C2E] transition-colors"><?php echo e($other->title); ?></span>
                                    <span class="block text-[10px] text-[#7E7367]"><?php echo e($other->duration); ?></span>
                                </div>
                            </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── CTA BANNER ─── -->
<section class="relative bg-black py-16 sm:py-20 px-4 text-center overflow-hidden">
    <img src="<?php echo e(asset('images/banner.png')); ?>" alt="Prayer Flags" class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative z-10 max-w-2xl mx-auto space-y-4">
        <h2 class="font-['Cormorant_Garamond',serif] text-3xl sm:text-4xl font-bold text-white leading-tight">Support Chogyal Rinpoche's Activities</h2>
        <p class="font-['Inter',sans-serif] text-sm text-white/80 leading-relaxed max-w-xl mx-auto">
            Your generosity helps us record and share teachings, maintain retreat facilities, and support underprivileged communities across the Himalayas.
        </p>
        <div class="flex flex-row items-center justify-center gap-4 pt-2">
            <a href="<?php echo e(route('support.donations')); ?>" class="inline-flex items-center px-6 py-2.5 bg-[#D87C2E] text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:bg-[#b86c28]">Make a Donation</a>
            <a href="<?php echo e(route('media')); ?>" class="inline-flex items-center px-6 py-2.5 border border-white/40 text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:border-white">All Teachings</a>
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
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/media-detail.blade.php ENDPATH**/ ?>