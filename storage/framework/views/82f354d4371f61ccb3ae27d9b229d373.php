<div class="w-full">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($successMessage): ?>
        <!-- Success State -->
        <div class="bg-[#FFFBF7] rounded-3xl p-8 text-center border border-[rgba(216,124,46,0.15)] shadow-md transition-all duration-300">
            <div class="w-16 h-16 bg-[rgba(216,124,46,0.1)] rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-[#D87C2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="font-cormorant text-2xl font-bold text-[#2C2520] mb-4">Message Sent!</h3>
            <p class="font-inter text-sm text-[#5B524A] leading-relaxed mb-8">
                <?php echo e($successMessage); ?>

            </p>
            <button wire:click="$set('successMessage', null)" class="px-8 py-3 bg-[#D87C2E] hover:bg-[#b86c28] text-white rounded-xl transition-all duration-300 font-inter font-medium tracking-wide uppercase text-xs shadow-md">
                Send Another Message
            </button>
        </div>
    <?php else: ?>
        <!-- Contact Form -->
        <form wire:submit.prevent="submitForm" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-10 border border-[rgba(216,124,46,0.12)] shadow-sm space-y-3.5 sm:space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-6">
                <!-- Name -->
                <div class="space-y-1">
                    <label for="name" class="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Your Name</label>
                    <input type="text" id="name" wire:model.blur="name" class="w-full px-3.5 sm:px-4 py-2 sm:py-3 rounded-xl bg-[#FFFBF7] border border-gray-200 focus:border-[#D87C2E] focus:bg-white text-xs sm:text-sm text-[#2C2520] outline-none transition-all duration-200" placeholder="John Doe">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                        <span class="block font-inter text-xs font-medium text-red-500 mt-1"><?php echo e($message); ?></span> 
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Email -->
                <div class="space-y-1">
                    <label for="email" class="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Your Email</label>
                    <input type="email" id="email" wire:model.blur="email" class="w-full px-3.5 sm:px-4 py-2 sm:py-3 rounded-xl bg-[#FFFBF7] border border-gray-200 focus:border-[#D87C2E] focus:bg-white text-xs sm:text-sm text-[#2C2520] outline-none transition-all duration-200" placeholder="john@example.com">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                        <span class="block font-inter text-xs font-medium text-red-500 mt-1"><?php echo e($message); ?></span> 
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Subject -->
            <div class="space-y-1">
                <label for="subject" class="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Subject</label>
                <input type="text" id="subject" wire:model.blur="subject" class="w-full px-3.5 sm:px-4 py-2 sm:py-3 rounded-xl bg-[#FFFBF7] border border-gray-200 focus:border-[#D87C2E] focus:bg-white text-xs sm:text-sm text-[#2C2520] outline-none transition-all duration-200" placeholder="How can we cooperate?">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                    <span class="block font-inter text-xs font-medium text-red-500 mt-1"><?php echo e($message); ?></span> 
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Message -->
            <div class="space-y-1">
                <label for="message" class="block font-inter text-[10px] sm:text-xs font-semibold text-[#8A7860] uppercase tracking-wider">Message</label>
                <textarea id="message" wire:model.blur="message" rows="3" class="w-full px-3.5 sm:px-4 py-2 sm:py-3 rounded-xl bg-[#FFFBF7] border border-gray-200 focus:border-[#D87C2E] focus:bg-white text-xs sm:text-sm text-[#2C2520] outline-none transition-all duration-200 resize-none" placeholder="Describe your request..."></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                    <span class="block font-inter text-xs font-medium text-red-500 mt-1"><?php echo e($message); ?></span> 
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Submit Button -->
            <div class="pt-1 sm:pt-2">
                <button type="submit" wire:loading.attr="disabled" class="w-full inline-flex items-center justify-center gap-2 px-6 sm:px-8 py-2.5 sm:py-3.5 bg-[#D87C2E] hover:bg-[#b86c28] disabled:bg-gray-400 text-white rounded-xl transition-all duration-300 font-inter font-semibold tracking-wider uppercase text-xs shadow-md hover:shadow-lg cursor-pointer">
                    <span wire:loading.remove wire:target="submitForm">Send Message</span>
                    <span wire:loading wire:target="submitForm" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Sending...
                    </span>
                </button>
            </div>

        </form>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/contact-form.blade.php ENDPATH**/ ?>