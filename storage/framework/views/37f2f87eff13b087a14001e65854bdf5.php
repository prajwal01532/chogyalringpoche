<nav id="main-nav" class="sticky top-0 left-0 right-0 z-50 transition-shadow duration-300">
<script>
(function(){
    var nav = document.getElementById('main-nav');
    if (!nav) { document.addEventListener('DOMContentLoaded', function(){ nav = document.getElementById('main-nav'); if(nav) init(); }); } else { init(); }
    function init(){
        window.addEventListener('scroll', function(){
            // A class, not an inline style: inline changes would undo the dark theme's header colours
            nav.classList.toggle('is-scrolled', window.scrollY > 8);
        }, { passive: true });
    }
})();
</script>
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 lg:px-16 py-4 flex items-center justify-between">
        <!-- Logo -->
      <a href="<?php echo e(route('home')); ?>" style="display: flex; align-items: center; gap: 8px; text-decoration: none;">
    <img src="<?php echo e(asset('images/Vector.svg')); ?>" alt="Chogyal Rinpoche" width="183.5" height="28.19" style="display: block;" />
</a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-8" style="margin: 0 auto;">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($item['children'])): ?>
                    <div class="relative group py-2">
                        <button class="nav-link flex items-center gap-1 font-inter font-medium uppercase cursor-pointer" style="font-size: 16px; font-weight: 500; line-height: 100%; letter-spacing: 1%; border: none; background: transparent; padding: 0; outline: none;">
                            <?php echo e($item['label']); ?>

                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <!-- Dropdown Menu -->
                        <div class="absolute left-1/2 -translate-x-1/2 mt-3 w-64 rounded-xl shadow-xl bg-[#F8F2EA] border border-primary-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                            <div class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-3 h-3 rotate-45 bg-[#F8F2EA] border-t border-l border-primary-100"></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <a href="<?php echo e($child['url']); ?>" class="nav-sub block px-6 py-3 font-inter text-xs font-semibold tracking-wider text-[#2C2520] hover:text-[#D87C2E] hover:bg-[#FFFBF7] transition-all duration-200 uppercase text-decoration-none">
                                    <?php echo e($child['label']); ?>

                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e($item['url']); ?>" class="nav-link" style="font-family: 'Inter', sans-serif; font-size: 16px; font-weight: 500; line-height: 100%; letter-spacing: 1%; text-decoration: none; text-transform: uppercase;">
                        <?php echo e($item['label']); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <!-- Right Side (Contact, Lang, Account) -->
        <div class="hidden md:flex items-center gap-4">
    <?php $navStudentUser = \Illuminate\Support\Facades\Auth::guard('student')->user(); ?>
    <a href="/contact" style="display: inline-flex; align-items: center; justify-content: center; padding: 10px 24px; border: 1.5px solid #D87C2E; color: #D87C2E; background: transparent; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; line-height: 100%; letter-spacing: 2%; text-align: center; text-transform: uppercase; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(216, 124, 46, 0.05)'" onmouseout="this.style.background='transparent'">
        <?php echo e(__('site.nav.contact')); ?>

    </a>
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('components.language-switcher', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-412615305-0', $__key);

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
    <?php echo $__env->make('partials.theme-toggle', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Account: round icon, menu on hover (or keyboard focus) -->
    <div class="nav-account">
        <a href="<?php echo e($navStudentUser ? route('student.courses') : route('student.sign-in')); ?>" class="nav-account-btn"
           aria-haspopup="true" aria-label="<?php echo e($navStudentUser ? __('site.account.nav_account') : __('site.account.nav_sign_in')); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($navStudentUser?->avatar_url): ?>
                <img src="<?php echo e($navStudentUser->avatar_url); ?>" alt="" style="width: 100%; height: 100%; border-radius: 9999px; object-fit: cover;">
            <?php elseif($navStudentUser): ?>
                <span style="font-family: 'Inter', sans-serif; font-weight: 700; font-size: 15px;"><?php echo e($navStudentUser->initial); ?></span>
            <?php else: ?>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4" /><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" /></svg>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <div class="nav-account-menu"><div class="nav-account-panel" role="menu">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($navStudentUser): ?>
                <div class="nav-account-who" style="display: flex; align-items: center; gap: 10px;">
                    <?php echo $__env->make('student.partials.avatar', ['student' => $navStudentUser, 'size' => 36], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div style="min-width: 0;">
                    <strong><?php echo e($navStudentUser->display_name); ?></strong>
                    <span><?php echo e($navStudentUser->email); ?></span>
                    </div>
                </div>
                <a href="<?php echo e(route('student.courses')); ?>" role="menuitem"><?php echo e(__('site.account.nav_view_profile')); ?></a>
                <form method="POST" action="<?php echo e(route('student.sign-out')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" role="menuitem"><?php echo e(__('site.account.nav_log_out')); ?></button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('student.sign-in')); ?>" role="menuitem"><?php echo e(__('site.account.nav_log_in')); ?></a>
                <a href="<?php echo e(route('student.register')); ?>" role="menuitem"><?php echo e(__('site.account.nav_sign_up')); ?></a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div></div>
    </div>
    <style>
        .nav-account { position: relative; }
        .nav-account-btn { overflow: hidden; padding: 0; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 9999px; border: 1.5px solid rgba(44,37,32,0.18); color: #2C2520; background: transparent; text-decoration: none; transition: all 0.2s ease; }
        .nav-account:hover .nav-account-btn, .nav-account:focus-within .nav-account-btn { border-color: #D87C2E; color: #D87C2E; background: rgba(216,124,46,0.06); }
        /* padding-top bridges the gap so the menu stays open while the pointer moves down to it */
        .nav-account-menu { position: absolute; right: 0; top: 100%; padding-top: 10px; min-width: 220px; opacity: 0; visibility: hidden; transform: translateY(4px); transition: all 0.2s ease; z-index: 60; }
        .nav-account:hover .nav-account-menu, .nav-account:focus-within .nav-account-menu { opacity: 1; visibility: visible; transform: none; }
        .nav-account-panel { background: #F8F2EA; border: 1px solid rgba(216,124,46,0.18); border-radius: 12px; padding: 6px 0; box-shadow: 0 12px 28px rgba(44,37,32,0.12); overflow: hidden; }
        .nav-account-menu a, .nav-account-menu button { display: block; width: 100%; text-align: left; padding: 11px 20px; font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #2C2520; text-decoration: none; background: transparent; border: 0; cursor: pointer; }
        .nav-account-menu a:hover, .nav-account-menu button:hover { color: #D87C2E; background: #FFFBF7; }
        .nav-account-who { padding: 12px 20px 10px; border-bottom: 1px solid rgba(216,124,46,0.15); margin-bottom: 4px; font-family: 'Inter', sans-serif; }
        .nav-account-who strong { display: block; font-size: 14px; font-weight: 600; color: #2C2520; }
        .nav-account-who span { display: block; font-size: 12px; color: #8A7860; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 190px; }
        /* Header background + the shadow it gets once the page scrolls (same in light and dark) */
        #main-nav { background: #F8F2EA; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
        #main-nav.is-scrolled { box-shadow: 0 2px 20px rgba(44,37,32,0.08); }
    </style>
</div>
        <!-- Mobile: theme switch + menu button -->
        <div class="md:hidden flex items-center gap-3">
            <?php echo $__env->make('partials.theme-toggle', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button wire:click="toggleMobileMenu" class="text-[#2C2520] hover:text-[#D87C2E] focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isMobileMenuOpen): ?>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    <?php else: ?>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isMobileMenuOpen): ?>
        <div class="absolute top-full left-0 w-full bg-[#F8F2EA] shadow-xl py-6 px-8 flex flex-col gap-4 md:hidden border-t border-[rgba(216,124,46,0.15)] max-h-[80vh] overflow-y-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($item['children'])): ?>
                    <div x-data="{ open: false }" class="flex flex-col gap-2">
                        <button @click="open = !open" class="nav-sub flex items-center justify-between w-full font-inter text-sm font-semibold tracking-wider text-[#2C2520] uppercase text-left py-1" style="background: none; border: none; outline: none; padding: 0; cursor: pointer;">
                            <span><?php echo e($item['label']); ?></span>
                            <svg class="w-4 h-4 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition class="pl-4 flex flex-col gap-3 border-l border-[rgba(216,124,46,0.15)] mt-1 pb-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <a href="<?php echo e($child['url']); ?>" wire:click="closeMobileMenu" class="nav-sub font-inter text-xs font-semibold tracking-wider text-[#5B524A] hover:text-[#D87C2E] uppercase text-decoration-none py-1">
                                    <?php echo e($child['label']); ?>

                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e($item['url']); ?>" wire:click="closeMobileMenu" class="nav-sub" style="font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; color: #2C2520; text-transform: uppercase; text-decoration: none;">
                        <?php echo e($item['label']); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <hr style="border-color: rgba(216, 124, 46, 0.15); margin: 16px 0;">
            <?php $navStudentUser = \Illuminate\Support\Facades\Auth::guard('student')->user(); $mLink = "display: inline-flex; align-items: center; gap: 8px; color: #2C2520; font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; text-decoration: none; background: transparent; border: 0; padding: 0; cursor: pointer;"; ?>
            <div style="display: flex; align-items: center; justify-content: center; gap: 20px; margin-bottom: 14px;">
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 9999px; border: 1.5px solid rgba(44,37,32,0.18); color: #2C2520;"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4" /><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" /></svg></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($navStudentUser): ?>
                    <a href="<?php echo e(route('student.courses')); ?>" wire:click="closeMobileMenu" style="<?php echo e($mLink); ?>"><?php echo e(__('site.account.nav_view_profile')); ?></a>
                    <form method="POST" action="<?php echo e(route('student.sign-out')); ?>" style="margin: 0;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" style="<?php echo e($mLink); ?> color: #C36720;"><?php echo e(__('site.account.nav_log_out')); ?></button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('student.sign-in')); ?>" wire:click="closeMobileMenu" style="<?php echo e($mLink); ?>"><?php echo e(__('site.account.nav_log_in')); ?></a>
                    <a href="<?php echo e(route('student.register')); ?>" wire:click="closeMobileMenu" style="<?php echo e($mLink); ?> color: #C36720;"><?php echo e(__('site.account.nav_sign_up')); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <a href="/contact" wire:click="closeMobileMenu" style="display: inline-flex; align-items: center; justify-content: center; padding: 10px 24px; border: 1.5px solid #D87C2E; color: #D87C2E; background: transparent; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; text-decoration: none;">
                <?php echo e(__('site.nav.contact')); ?>

            </a>
            <div class="mt-4 flex justify-center">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('components.language-switcher', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-412615305-1', $__key);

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
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</nav>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/components/navigation.blade.php ENDPATH**/ ?>