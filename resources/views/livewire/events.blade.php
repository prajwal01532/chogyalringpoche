@php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.events_page.{$key}";
        if (App::getLocale() !== 'en') {
            if (Lang::has($transKey)) {
                return __($transKey);
            }
            $value = $settings[$key] ?? $default;
            if (is_string($value) && !empty(trim($value)) && !filter_var($value, FILTER_VALIDATE_URL) && !preg_match('/\.(jpg|jpeg|png|gif|webp|svg|pdf)$/i', $value)) {
                return \App\Helpers\TranslationHelper::translate($value, App::getLocale());
            }
            return $value;
        }
        return $settings[$key] ?? $default;
    };
@endphp
<div>

{{-- ============ HERO ============ --}}

<section class="bg-[#FAF8F5] border-b border-black/5 pt-3 sm:pt-8 pb-4 sm:pb-8">
<div class="max-w-[1200px] mx-auto px-4 sm:px-6">
<div class="grid lg:grid-cols-2 gap-4 lg:gap-12 items-center">

    {{-- Left: heading + copy + CTAs --}}
    <div>
        <h1 class="font-serif text-[32px] sm:text-[40px] md:text-[52px] font-light text-[#2C2520] leading-[1.1] mb-3 sm:mb-6">
            {{ $getSetting('hero_title', __('site.events_page.hero_title')) }}
            <em class="not-italic font-normal text-[#D87C2E] italic">{{ $getSetting('hero_title_italic', __('site.events_page.hero_title_italic')) }}</em>
        </h1>

        <div class="flex items-center gap-2 mb-3 sm:mb-6">
            <span class="w-1 h-1 rounded-full bg-[#D87C2E]/40"></span>
            <span class="w-1 h-1 rounded-full bg-[#D87C2E]/60"></span>
            <span class="w-8 h-px bg-[#D87C2E]/40"></span>
            <span class="w-1 h-1 rounded-full bg-[#D87C2E]/60"></span>
            <span class="w-1 h-1 rounded-full bg-[#D87C2E]/40"></span>
        </div>

        <p class="font-sans text-xs sm:text-sm text-[#7E7367] leading-relaxed max-w-md mb-3 sm:mb-9">
            {{ $getSetting('hero_desc', __('site.events_page.hero_desc')) }}
        </p>


    </div>

    {{-- Right: featured upcoming event or placeholder --}}
    <div class="relative rounded-2xl sm:rounded-[24px] overflow-hidden shadow-xl sm:shadow-2xl shadow-black/10">
        @php
            $featured = $upcomingEvents->first() ?? $pastEvents->first();
            $featuredImage = ($featured && $featured->image_url) ? $featured->image_url : asset('images/meditation-practice.png');
        @endphp
        @if($featured)
            <img src="{{ $featuredImage }}" alt="{{ $featured->title }}"
                 class="w-full h-[260px] sm:h-[440px] object-cover">
        @else
            <img src="{{ asset('images/meditation-practice.png') }}" alt="Teachings"
                 class="w-full h-[260px] sm:h-[440px] object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#1C1714]/90 via-[#1C1714]/50 to-transparent backdrop-blur-[2.5px]"></div>
 
        @if($featured)
        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-7 text-white z-10">
            <p class="text-[#F4A65B] text-[10px] sm:text-[11px] font-bold tracking-[0.12em] uppercase mb-1 sm:mb-2">
                {{ $upcomingEvents->first() ? $getSetting('next_teaching', __('site.events_page.next_teaching')) : 'Featured Event' }}
            </p>
            <h3 class="font-serif text-lg sm:text-2xl font-semibold leading-snug mb-2 sm:mb-3 text-white" style="color: #ffffff !important;">{{ $featured->title }}</h3>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-sans text-xs text-white/85 mb-2" style="color: rgba(255,255,255,0.9) !important;">
                <span class="inline-flex items-center gap-1.5">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    {{ $featured->event_date->translatedFormat('D, d M Y') }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ $featured->location }}
                </span>
            </div>
            @php
                $featuredUrl = ($featured->link && $featured->link !== '#') ? $featured->link : route('events.show', \Illuminate\Support\Str::slug($featured->title));
            @endphp
            <a href="{{ $featuredUrl }}"
               class="inline-flex items-center gap-2 bg-[#D87C2E] font-sans text-xs sm:text-sm font-semibold px-4 sm:px-6 py-2 sm:py-3 rounded-full hover:bg-[#C36720] transition-colors mt-2 sm:mt-4 text-white" style="color: #ffffff !important;">
                {{ $getSetting('view_details', __('site.events_page.view_details')) }}
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
        @endif
    </div>
</div>
</div>
</section>

{{-- ============ FILTER PILLS ============ --}}

<section class="bg-white border-b border-black/5 py-3 sm:py-6">
<div class="max-w-[1200px] mx-auto px-4 sm:px-6 flex flex-wrap gap-2 sm:gap-3">
    @foreach($filters as $f)
        <button
            type="button"
            wire:click="setFilter('{{ $f }}')"
            class="font-sans text-xs sm:text-sm font-medium px-4 sm:px-6 py-1.5 sm:py-2.5 rounded-full border transition-colors
                {{ $activeFilter === $f ? 'bg-[#D87C2E] border-[#D87C2E] text-white shadow-md shadow-[#D87C2E]/20' : 'bg-white border-black/10 text-[#5C5248] hover:border-[#D87C2E] hover:text-[#D87C2E]' }}">
            {{ __('site.events.' . ($f === 'All' ? 'all_activity' : strtolower($f))) }}
        </button>
    @endforeach
</div>
</section>

{{-- ============ UPCOMING EVENTS ============ --}}

<section class="bg-white py-4 sm:py-10">
<div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <h2 class="font-serif text-2xl sm:text-3xl font-light text-[#2C2520] mb-2 sm:mb-3">
        {{ $getSetting('upcoming', __('site.events_page.upcoming')) }}
    </h2>

    @if($upcomingEvents->isEmpty())
        <div class="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-black/10">
            <p class="font-sans text-sm sm:text-base text-[#9E9285]">{{ $getSetting('no_events', __('site.events_page.no_events')) }}</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
            @foreach($upcomingEvents as $event)
                <div class="bg-[#FAF8F5] border border-black/5 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                    <div class="relative h-36 sm:h-48 overflow-hidden bg-black/5">
                        @if($event->image_url)
                            <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-black/20">No image</div>
                        @endif
                        <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-white/95 text-[#2C2520] font-sans text-[10px] sm:text-xs font-semibold px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full uppercase tracking-wider shadow-sm">
                            {{ __('site.events.' . strtolower($event->category)) }}
                        </span>
                    </div>
                    <div class="p-3.5 sm:p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-2 text-[11px] sm:text-xs text-[#D87C2E] font-semibold mb-1.5 sm:mb-3">
                            <span class="uppercase tracking-wider">{{ $event->event_date->translatedFormat('l') }}</span>
                            <span>·</span>
                            <span>{{ $event->event_date->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="font-serif text-lg sm:text-xl font-semibold text-[#2C2520] mb-1.5 sm:mb-3 line-clamp-2">{{ $event->title }}</h3>
                        <p class="font-sans text-xs sm:text-sm text-[#7E7367] leading-relaxed mb-3 sm:mb-6 line-clamp-3 flex-grow">
                            {{ $event->description }}
                        </p>
                        <div class="border-t border-black/5 pt-2.5 sm:pt-4 mt-auto flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 font-sans text-[11px] sm:text-xs text-[#9E9285] truncate max-w-[150px]">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                {{ $event->location }}
                            </span>
                            @php
                                $eventUrl = ($event->link && $event->link !== '#') ? $event->link : route('events.show', \Illuminate\Support\Str::slug($event->title));
                            @endphp
                            <a href="{{ $eventUrl }}"
                               class="inline-flex items-center gap-1 text-[#D87C2E] font-sans text-[10px] sm:text-xs font-bold uppercase tracking-wider hover:text-[#C36720] transition-colors">
                                {{ $getSetting('view_details', __('site.events_page.view_details')) }}
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
</section>

{{-- ============ PAST EVENTS ============ --}}

<section class="bg-[#FAF8F5] py-4 sm:py-10 border-t border-black/5">
<div class="max-w-[1200px] mx-auto px-4 sm:px-6">
    <h2 class="font-serif text-2xl sm:text-3xl font-light text-[#2C2520] mb-2 sm:mb-3">
        {{ $getSetting('past', __('site.events_page.past')) }}
    </h2>

    @if($pastEvents->isEmpty())
        <div class="text-center py-10">
            <p class="font-sans text-sm text-[#9E9285]">{{ __('site.events_page.no_past_events', ['default' => 'No past events found.']) }}</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
            @foreach($pastEvents as $event)
                <div class="bg-white border border-black/5 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                    <div class="relative h-36 sm:h-48 overflow-hidden bg-black/5">
                        @if($event->image_url)
                            <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                                 class="w-full h-full object-cover grayscale opacity-75">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-black/20">No image</div>
                        @endif
                        <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-white/95 text-[#2C2520] font-sans text-[10px] sm:text-xs font-semibold px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full uppercase tracking-wider shadow-sm">
                            {{ __('site.events.' . strtolower($event->category)) }}
                        </span>
                    </div>
                    <div class="p-3.5 sm:p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-2 text-[11px] sm:text-xs text-[#9E9285] font-semibold mb-1.5 sm:mb-3">
                            <span class="uppercase tracking-wider">{{ $event->event_date->translatedFormat('l') }}</span>
                            <span>·</span>
                            <span>{{ $event->event_date->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="font-serif text-lg sm:text-xl font-semibold text-[#2C2520]/80 mb-1.5 sm:mb-3 line-clamp-2">{{ $event->title }}</h3>
                        <p class="font-sans text-xs sm:text-sm text-[#9E9285] leading-relaxed mb-3 sm:mb-6 line-clamp-3 flex-grow">
                            {{ $event->description }}
                        </p>
                        <div class="border-t border-black/5 pt-2.5 sm:pt-4 mt-auto flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 font-sans text-[11px] sm:text-xs text-[#9E9285] truncate max-w-[150px]">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                {{ $event->location }}
                            </span>
                            @php
                                $pastEventUrl = ($event->link && $event->link !== '#') ? $event->link : route('events.show', \Illuminate\Support\Str::slug($event->title));
                            @endphp
                            <a href="{{ $pastEventUrl }}"
                               class="inline-flex items-center gap-1 text-[#9E9285] font-sans text-[10px] sm:text-xs font-bold uppercase tracking-wider hover:text-[#C36720] transition-colors">
                                {{ $getSetting('view_details', __('site.events_page.view_details')) }}
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
</section>

{{-- ============ MORE INFO & CALLOUTS ============ --}}

<section class="bg-white py-6 sm:py-10 border-t border-black/5">
<div class="max-w-[1200px] mx-auto px-6">
    <div class="grid md:grid-cols-2 gap-8">
        {{-- Join Live --}}
        <div class="relative rounded-2xl overflow-hidden min-h-[240px] flex items-end p-8">
            <img src="{{ asset('images/webcast-hands.png') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1C1714]/90 via-[#1C1714]/50 to-transparent backdrop-blur-[2.5px]"></div>
            <div class="relative z-10 text-white">
                <p class="flex items-center gap-2 text-[11px] font-bold tracking-[0.1em] uppercase text-[#F4A65B] mb-3">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19V6l12-3v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                    {{ $getSetting('cant_travel', __('site.events_page.cant_travel')) }}
                </p>
                <p class="font-sans text-sm text-white mb-5" style="color: rgba(255, 255, 255, 0.95) !important;">{{ $getSetting('cant_travel_desc', __('site.events_page.cant_travel_desc')) }}</p>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-[#D87C2E] text-white font-sans text-sm font-semibold px-6 py-3 rounded-full hover:bg-[#C36720] transition-colors mb-3" style="color: #ffffff !important;">
                    {{ $getSetting('book_webcast', __('site.events_page.book_webcast')) }}
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <p class="font-sans text-xs text-white/80" style="color: rgba(255, 255, 255, 0.8) !important;">{{ $getSetting('recorded_desc', __('site.events_page.recorded_desc')) }}</p>
            </div>
        </div>

        {{-- Impact / Orphanage --}}
        <div class="relative rounded-2xl overflow-hidden min-h-[240px] flex items-end p-8">
            <img src="{{ asset('images/orphanage-kids.png') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1C1714]/90 via-[#1C1714]/50 to-transparent backdrop-blur-[2.5px]"></div>
            <div class="relative z-10 text-white max-w-md">
                <p class="flex items-center gap-2 text-[11px] font-bold tracking-[0.1em] uppercase text-[#F4A65B] mb-3">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    {{ $getSetting('participation_impact', __('site.events_page.participation_impact')) }}
                </p>
                <h3 class="font-serif text-2xl font-semibold leading-snug mb-2 text-white" style="color: #ffffff !important;">
                    {{ $getSetting('impact_title', __('site.events_page.impact_title')) }}
                </h3>
                <p class="font-sans text-sm text-white mb-4" style="color: rgba(255, 255, 255, 0.95) !important;">
                    {{ $getSetting('impact_desc', __('site.events_page.impact_desc')) }}
                </p>
                <a href="{{ route('project.detail', 'sertshang-home') }}" class="inline-flex items-center gap-1.5 font-sans text-sm font-semibold text-[#F4A65B] hover:underline" style="color: #F4A65B !important;">
                    {{ $getSetting('learn_project', __('site.events_page.learn_project')) }}
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </div>
    </div>

</div>
</section>

{{-- ============ QUOTE BANNER ============ --}}

<section class="relative bg-black py-16 sm:py-24 px-6 overflow-hidden">
    <img src="{{ asset('images/banner.png') }}" alt="Prayer Flags" class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative z-10 max-w-4xl mx-auto text-center space-y-5">
        <p style="font-family: 'Cormorant Garamond', serif; font-size: clamp(26px, 3.5vw, 44px); font-weight: 500; font-style: italic; color: #ffffff; line-height: 1.35; max-width: 880px; margin: 0 auto 16px;">
            &ldquo;{{ $getSetting('quote', __('site.events_page.quote')) }}&rdquo;
        </p>
        <p style="font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 600; letter-spacing: 0.2em; color: rgba(255,255,255,0.9); text-transform: uppercase;">&mdash; {{ $getSetting('quote_author', __('site.events_page.quote_author')) }}</p>
    </div>
</section>

</div>