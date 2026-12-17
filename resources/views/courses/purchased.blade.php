<x-layouts.app :title="__('site.courses_page.purchased_title_' . $state)" :description="$course->title">
<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
    <div class="max-w-[640px] mx-auto px-6 text-center">
        <span class="block text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-4">{{ $course->title }}</span>
        <h1 class="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-6">
            {{ __('site.courses_page.purchased_title_' . $state) }}
        </h1>

        @if($state === 'confirmed')
            <p class="text-lg text-[#4A4038] leading-relaxed mb-10">{{ __('site.courses_page.purchased_confirmed', ['course' => $course->title]) }}</p>
        @elseif($state === 'failed')
            <p class="text-lg text-[#4A4038] leading-relaxed mb-10">{{ __('site.courses_page.purchased_failed') }}</p>
        @else
            <p class="text-lg text-[#4A4038] leading-relaxed mb-10">{{ __('site.courses_page.purchased_waiting') }}</p>
            <script>
                // Wait for Dodo's webhook: check again every 4 seconds, for about two minutes.
                (function () {
                    var key = 'purchase-wait-' + location.search;
                    var tries = parseInt(sessionStorage.getItem(key) || '0', 10);
                    if (tries < 30) {
                        sessionStorage.setItem(key, String(tries + 1));
                        setTimeout(function () { location.reload(); }, 4000);
                    }
                })();
            </script>
        @endif

        <a href="{{ route('courses.detail', $course->slug) }}"
           style="display: inline-block; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 28px; border-radius: 12px;">
            {{ __('site.courses_page.back_to_course') }}
        </a>
    </div>
</div>
</x-layouts.app>
