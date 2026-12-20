<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-4 md:py-20">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        
        <!-- Header & Search -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-8 pb-4 md:pb-12 border-b border-[rgba(44,37,32,0.08)]">
            <div>
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase mb-1.5 md:mb-3"><?php echo e(__('site.blog_page.hero_label')); ?></span>
                <h1 class="font-['Cormorant_Garamond'] text-3xl md:text-6xl leading-[1.05] text-[#2C2520] font-medium">
                    <?php echo e(__('site.blog_page.hero_title')); ?> <span class="italic"><?php echo e(__('site.blog_page.hero_title_italic')); ?></span>
                </h1>
                <p class="text-xs sm:text-sm text-[#6B5F56] mt-2 md:mt-4 max-w-lg leading-relaxed">
                    <?php echo e(__('site.blog_page.hero_desc')); ?>

                </p>
            </div>
            
            <!-- Beautiful Search Box -->
            <div class="w-full md:w-80 relative">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    placeholder="<?php echo e(__('site.blog_page.search_placeholder')); ?>" 
                    class="w-full px-4 py-2 sm:py-3 pl-10 sm:pl-12 rounded-xl bg-white border border-[rgba(44,37,32,0.12)] text-xs sm:text-sm text-[#2C2520] placeholder-[#8A7860] focus:outline-none focus:border-[#D87C2E] focus:ring-1 focus:ring-[#D87C2E] transition-all"
                />
                <span class="absolute left-3.5 sm:left-4 top-1/2 -translate-y-1/2 text-[#8A7860]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- Categories Selector -->
        <div class="flex flex-wrap gap-1.5 sm:gap-3 py-3 md:py-8 overflow-x-auto scrollbar-none">
            <button 
                wire:click="setCategory('all')" 
                class="px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer <?php echo e($activeCategory === 'all' ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]'); ?>"
            >
                <?php echo e(__('site.blog_page.all_articles')); ?>

            </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $catSlug = Str::slug($cat->category, '_');
                    $catName = __('site.blog_page.categories.' . $catSlug);
                    if ($catName === 'site.blog_page.categories.' . $catSlug) {
                        $catName = $cat->category;
                    }
                ?>
                <button 
                    wire:click="setCategory('<?php echo e($cat->category); ?>')" 
                    class="px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer <?php echo e($activeCategory === $cat->category ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]'); ?>"
                >
                    <?php echo e($catName); ?> <span class="text-[10px] opacity-70 ml-1">(<?php echo e($cat->count); ?>)</span>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <!-- Featured Post Section -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured): ?>
            <?php
                $fTitle = __('site.blog_page.posts.' . $featured->slug . '.title');
                if ($fTitle === 'site.blog_page.posts.' . $featured->slug . '.title') {
                    $fTitle = $featured->title;
                }
                $fExcerpt = __('site.blog_page.posts.' . $featured->slug . '.excerpt');
                if ($fExcerpt === 'site.blog_page.posts.' . $featured->slug . '.excerpt') {
                    $fExcerpt = $featured->excerpt;
                }
                $fCatSlug = Str::slug($featured->category, '_');
                $fCatName = __('site.blog_page.categories.' . $fCatSlug);
                if ($fCatName === 'site.blog_page.categories.' . $fCatSlug) {
                    $fCatName = $featured->category;
                }
                $fReadingTime = $featured->reading_time;
                if (app()->getLocale() === 'zh') {
                    $fReadingTime = str_replace('min', '分钟', $fReadingTime);
                }
                $fDate = app()->getLocale() === 'zh' 
                    ? $featured->published_at->format('Y年m月d日') 
                    : $featured->published_at->format('M d, Y');
            ?>
            <div class="mb-6 md:mb-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 lg:gap-12 items-center bg-[#FAF8F5] rounded-2xl border border-[rgba(44,37,32,0.06)] p-3.5 md:p-8">
                    <!-- Image -->
                    <div class="lg:col-span-7">
                        <a href="<?php echo e(route('blog.detail', $featured->slug)); ?>" class="block overflow-hidden rounded-xl aspect-[16/10] bg-[#2C2520] group shadow-sm">
                            <img 
                                src="<?php echo e($featured->image_url); ?>" 
                                alt="<?php echo e($fTitle); ?>" 
                                class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 opacity-90"
                            />
                        </a>
                    </div>
                    <!-- Metadata & Details -->
                    <div class="lg:col-span-5 flex flex-col justify-between h-full py-1">
                        <div>
                            <div class="flex items-center gap-2.5 text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2 md:mb-4">
                                <span><?php echo e($fCatName); ?></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                                <span class="text-[#8A7860] lowercase"><?php echo e($fReadingTime); ?></span>
                            </div>
                            <h2 class="font-['Cormorant_Garamond'] text-xl md:text-4xl leading-tight text-[#2C2520] font-medium hover:text-[#D87C2E] transition-colors mb-2 md:mb-4">
                                <a href="<?php echo e(route('blog.detail', $featured->slug)); ?>"><?php echo e($fTitle); ?></a>
                            </h2>
                            <p class="text-xs sm:text-sm text-[#6B5F56] leading-relaxed mb-3 md:mb-6">
                                <?php echo e($fExcerpt); ?>

                            </p>
                        </div>
                        <div class="flex items-center justify-between border-t border-[rgba(44,37,32,0.08)] pt-2.5 md:pt-5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#EAE3D8] flex items-center justify-center text-[10px] sm:text-[11px] font-bold text-[#D87C2E]">
                                    CR
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-[#2C2520]"><?php echo e($featured->author); ?></p>
                                    <p class="text-[10px] text-[#8A7860]"><?php echo e($fDate); ?></p>
                                </div>
                            </div>
                            <a href="<?php echo e(route('blog.detail', $featured->slug)); ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                                <?php echo e(__('site.blog_page.read_article')); ?>

                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Secondary Grid -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($gridPosts->count() > 0): ?>
            <div>
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-3 md:mb-8"><?php echo e(__('site.blog_page.latest_reflections')); ?></span>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $gridPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $pTitle = __('site.blog_page.posts.' . $post->slug . '.title');
                            if ($pTitle === 'site.blog_page.posts.' . $post->slug . '.title') {
                                $pTitle = $post->title;
                            }
                            $pExcerpt = __('site.blog_page.posts.' . $post->slug . '.excerpt');
                            if ($pExcerpt === 'site.blog_page.posts.' . $post->slug . '.excerpt') {
                                $pExcerpt = $post->excerpt;
                            }
                            $pCatSlug = Str::slug($post->category, '_');
                            $pCatName = __('site.blog_page.categories.' . $pCatSlug);
                            if ($pCatName === 'site.blog_page.categories.' . $pCatSlug) {
                                $pCatName = $post->category;
                            }
                            $pReadingTime = $post->reading_time;
                            if (app()->getLocale() === 'zh') {
                                $pReadingTime = str_replace('min', '分钟', $pReadingTime);
                            }
                            $pDate = app()->getLocale() === 'zh' 
                                ? $post->published_at->format('Y年m月d日') 
                                : $post->published_at->format('M d, Y');
                        ?>
                        <article class="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                            <div>
                                <!-- Post Image -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->image_path): ?>
                                    <a href="<?php echo e(route('blog.detail', $post->slug)); ?>" class="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                                        <img 
                                            src="<?php echo e($post->image_url); ?>" 
                                            alt="<?php echo e($pTitle); ?>" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90"
                                        />
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <!-- Content -->
                                <div class="p-3.5 md:p-6">
                                    <div class="flex items-center gap-2 text-[10px] sm:text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-1.5 md:mb-3">
                                        <span><?php echo e($pCatName); ?></span>
                                        <span class="w-1 h-1 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                                        <span class="text-[#8A7860] lowercase"><?php echo e($pReadingTime); ?></span>
                                    </div>
                                    <h3 class="font-['Cormorant_Garamond'] text-lg sm:text-2xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-1.5 md:mb-3">
                                        <a href="<?php echo e(route('blog.detail', $post->slug)); ?>"><?php echo e($pTitle); ?></a>
                                    </h3>
                                    <p class="text-xs text-[#6B5F56] leading-relaxed line-clamp-3">
                                        <?php echo e($pExcerpt); ?>

                                    </p>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="px-3.5 pb-3.5 pt-2.5 md:px-6 md:pb-6 md:pt-4 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between">
                                <span class="text-[10px] text-[#8A7860] font-medium"><?php echo e($pDate); ?></span>
                                <a href="<?php echo e(route('blog.detail', $post->slug)); ?>" class="inline-flex items-center gap-1 text-xs font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                                    <?php echo e(__('site.blog_page.read')); ?>

                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                                </a>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        <?php elseif(!$featured): ?>
            <!-- Empty State -->
            <div class="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-[rgba(44,37,32,0.12)]">
                <svg class="w-12 h-12 text-[#8A7860] mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15m0 0l6.75 6.75M4.5 12l6.75-6.75" />
                </svg>
                <h3 class="font-['Cormorant_Garamond'] text-2xl text-[#2C2520] mb-2"><?php echo e(__('site.blog_page.empty_title')); ?></h3>
                <p class="text-sm text-[#6B5F56]"><?php echo e(__('site.blog_page.empty_desc')); ?></p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        
    </div>
</div>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/blog.blade.php ENDPATH**/ ?>