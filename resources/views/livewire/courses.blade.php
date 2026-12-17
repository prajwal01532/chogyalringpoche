<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-4 md:py-20">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        @include('student.partials.notice')

        <!-- Header & Search -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-8 pb-4 md:pb-12 border-b border-[rgba(44,37,32,0.08)]">
            <div>
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase mb-1.5 md:mb-3">{{ __('site.courses_page.hero_label') }}</span>
                <h1 class="font-['Cormorant_Garamond'] text-3xl md:text-6xl leading-[1.05] text-[#2C2520] font-medium">
                    {{ __('site.courses_page.hero_title') }} <span class="italic">{{ __('site.courses_page.hero_title_italic') }}</span>
                </h1>
                <p class="text-xs sm:text-sm text-[#6B5F56] mt-2 md:mt-4 max-w-lg leading-relaxed">
                    {{ __('site.courses_page.hero_desc') }}
                </p>
            </div>

            <div class="w-full md:w-80 relative">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __('site.courses_page.search_placeholder') }}"
                    class="w-full px-4 py-2 sm:py-3 pl-10 sm:pl-12 rounded-xl bg-white border border-[rgba(44,37,32,0.12)] text-xs sm:text-sm text-[#2C2520] placeholder-[#8A7860] focus:outline-none focus:border-[#D87C2E] focus:ring-1 focus:ring-[#D87C2E] transition-all"
                />
                <span class="absolute left-3.5 sm:left-4 top-1/2 -translate-y-1/2 text-[#8A7860]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- Categories -->
        <div class="flex flex-wrap gap-1.5 sm:gap-3 py-3 md:py-8 overflow-x-auto scrollbar-none">
            <button
                wire:click="setCategory('all')"
                class="px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer {{ $activeCategory === 'all' ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]' }}"
            >
                {{ __('site.courses_page.all_courses') }}
            </button>
            @foreach($categories as $cat)
                <button
                    wire:click="setCategory(@js($cat->category))"
                    class="px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer {{ $activeCategory === $cat->category ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]' }}"
                >
                    {{ $cat->category }} <span class="text-[10px] opacity-70 ml-1">({{ $cat->count }})</span>
                </button>
            @endforeach
        </div>

        <!-- Featured Course -->
        @if($featured)
            <div class="mb-6 md:mb-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 lg:gap-12 items-center bg-[#FAF8F5] rounded-2xl border border-[rgba(44,37,32,0.06)] p-3.5 md:p-8">
                    <div class="lg:col-span-7">
                        <a href="{{ route('courses.detail', $featured->slug) }}" class="block overflow-hidden rounded-xl aspect-[16/10] bg-[#2C2520] group shadow-sm">
                            <img src="{{ $featured->image_url }}" alt="{{ $featured->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 opacity-90" />
                        </a>
                    </div>
                    <div class="lg:col-span-5 flex flex-col justify-between h-full py-1">
                        <div>
                            <div class="flex items-center gap-2.5 text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2 md:mb-4">
                                <span>{{ $featured->category }}</span>
                                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                                <span class="text-[#8A7860]">{{ $featured->isReleased() ? __('site.courses_page.self_paced') : __('site.courses_page.coming_soon') }}</span>
                            </div>
                            <h2 class="font-['Cormorant_Garamond'] text-xl md:text-4xl leading-tight text-[#2C2520] font-medium hover:text-[#D87C2E] transition-colors mb-2 md:mb-4">
                                <a href="{{ route('courses.detail', $featured->slug) }}">{{ $featured->title }}</a>
                            </h2>
                            <p class="text-xs sm:text-sm text-[#6B5F56] leading-relaxed mb-3 md:mb-6">
                                {{ $featured->excerpt }}
                            </p>
                        </div>
                        @if($featured->catalogue_meta || $featured->workbook_label)
                            <p class="text-xs text-[#6B5F56] mb-3 md:mb-5">
                                {{ $featured->catalogue_meta ?: __('site.courses_page.self_paced') }}@if($featured->workbook_label) <span class="text-[#8A7860]">+ {{ $featured->workbook_label }}</span>@endif
                            </p>
                        @endif
                        <div class="flex items-center justify-between border-t border-[rgba(44,37,32,0.08)] pt-2.5 md:pt-5" style="gap: 12px;">
                            <p class="font-['Cormorant_Garamond'] text-2xl md:text-3xl font-medium text-[#2C2520]">{{ $featured->price_label }}</p>
                            @include('courses.partials.card-action', ['course' => $featured, 'state' => $cardState($featured)])
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Course Grid -->
        @if($gridCourses->count() > 0)
            <div>
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-3 md:mb-8">{{ __('site.courses_page.more_courses') }}</span>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                    @foreach($gridCourses as $course)
                        <article class="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                            <div>
                                @if($course->image_path)
                                    <a href="{{ route('courses.detail', $course->slug) }}" class="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                                        <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                                    </a>
                                @endif
                                <div class="p-3.5 md:p-6">
                                    <div class="flex items-center gap-2 text-[10px] sm:text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-1.5 md:mb-3">
                                        <span>{{ $course->category }}</span>
                                        <span class="w-1 h-1 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                                        @if($course->isReleased())
                                            <span class="text-[#8A7860]">{{ __('site.courses_page.self_paced') }}</span>
                                        @else
                                            <span class="text-[#C36720]">{{ __('site.courses_page.coming_soon') }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-['Cormorant_Garamond'] text-lg sm:text-2xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-1.5 md:mb-3">
                                        <a href="{{ route('courses.detail', $course->slug) }}">{{ $course->title }}</a>
                                    </h3>
                                    <p class="text-xs text-[#6B5F56] leading-relaxed line-clamp-3">
                                        {{ $course->excerpt }}
                                    </p>
                                    @if($course->catalogue_meta || $course->workbook_label)
                                        <p class="text-[11px] text-[#6B5F56] mt-2 md:mt-3">
                                            {{ $course->catalogue_meta ?: __('site.courses_page.self_paced') }}@if($course->workbook_label) <span class="text-[#8A7860]">+ {{ $course->workbook_label }}</span>@endif
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="px-3.5 pb-3.5 pt-2.5 md:px-6 md:pb-6 md:pt-4 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between" style="gap: 12px;">
                                <span class="font-['Cormorant_Garamond'] text-2xl font-medium text-[#2C2520]">{{ $course->price_label }}</span>
                                @include('courses.partials.card-action', ['course' => $course, 'state' => $cardState($course)])
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @elseif(!$featured)
            <div class="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-[rgba(44,37,32,0.12)]">
                <h3 class="font-['Cormorant_Garamond'] text-2xl text-[#2C2520] mb-2">{{ __('site.courses_page.empty_title') }}</h3>
                <p class="text-sm text-[#6B5F56]">{{ __('site.courses_page.empty_desc') }}</p>
            </div>
        @endif

    </div>
</div>
