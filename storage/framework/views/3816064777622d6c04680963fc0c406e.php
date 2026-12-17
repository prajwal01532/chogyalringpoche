<div>
    <!-- Mobile View: Side-by-side language selector (English | 中文) -->
    <div class="md:hidden flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-[rgba(44,37,32,0.15)] bg-[#FFFBF7]/90 shadow-xs text-xs font-semibold tracking-wider text-[#2C2520]" style="font-family: 'Inter', sans-serif;">
        <button 
            wire:click="switchLocale('en')" 
            type="button" 
            class="transition-colors border-none bg-transparent cursor-pointer px-1 py-0.5 rounded <?php echo e($currentLocale === 'en' ? 'text-[#D87C2E] font-bold' : 'text-[#7E7367] hover:text-[#D87C2E]'); ?>"
        >
            English
        </button>
        <span class="text-[#2C2520]/25 font-normal select-none">|</span>
        <button 
            wire:click="switchLocale('zh')" 
            type="button" 
            class="transition-colors border-none bg-transparent cursor-pointer px-1 py-0.5 rounded <?php echo e($currentLocale === 'zh' ? 'text-[#D87C2E] font-bold' : 'text-[#7E7367] hover:text-[#D87C2E]'); ?>"
        >
            中文
        </button>
    </div>

    <!-- Desktop View: Dropdown Menu -->
    <div x-data="{ open: false }" @click.outside="open = false" class="hidden md:inline-block relative text-left">
        <!-- Trigger Button -->
        <button 
            @click="open = !open" 
            type="button" 
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[rgba(44,37,32,0.12)] bg-[#FFFBF7]/60 text-xs font-semibold uppercase tracking-wider text-[#2C2520] hover:text-[#D87C2E] hover:border-[#D87C2E]/30 transition-all duration-200 cursor-pointer"
            style="font-family: 'Inter', sans-serif;"
        >
            <span><?php echo e($currentLocale === 'en' ? 'EN' : 'CH'); ?></span>
            <svg 
                class="w-3 h-3 text-[#7E7367] transition-transform duration-200" 
                :class="{'rotate-180 text-[#D87C2E]': open}"
                fill="none" 
                stroke="currentColor" 
                stroke-width="2.5" 
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>

        <!-- Dropdown Menu -->
        <div 
            x-show="open" 
            x-transition:enter="transition ease-out duration-100" 
            x-transition:enter-start="transform opacity-0 scale-95" 
            x-transition:enter-end="transform opacity-100 scale-100" 
            x-transition:leave="transition ease-in duration-75" 
            x-transition:leave-start="transform opacity-100 scale-100" 
            x-transition:leave-end="transform opacity-0 scale-95" 
            class="absolute right-0 mt-2 w-36 origin-top-right rounded-xl bg-[#F8F2EA] shadow-xl border border-[rgba(216,124,46,0.15)] focus:outline-none z-50 overflow-hidden py-1"
            style="display: none;"
        >
            <button 
                wire:click="switchLocale('en')" 
                @click="open = false"
                class="w-full text-left px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#2c2520] hover:text-[#D87C2E] hover:bg-[#FFFBF7] transition-all duration-150 border-none bg-transparent cursor-pointer flex items-center justify-between"
                style="font-family: 'Inter', sans-serif;"
            >
                <span>English</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentLocale === 'en'): ?>
                    <svg class="w-3.5 h-3.5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </button>
            <button 
                wire:click="switchLocale('zh')" 
                @click="open = false"
                class="w-full text-left px-4 py-2.5 text-xs font-semibold tracking-wider text-[#2c2520] hover:text-[#D87C2E] hover:bg-[#FFFBF7] transition-all duration-150 border-none bg-transparent cursor-pointer flex items-center justify-between"
                style="font-family: 'Inter', sans-serif;"
            >
                <span>中文 (繁體)</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentLocale === 'zh'): ?>
                    <svg class="w-3.5 h-3.5 text-[#D87C2E]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </button>
        </div>
    </div>
</div>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/components/language-switcher.blade.php ENDPATH**/ ?>