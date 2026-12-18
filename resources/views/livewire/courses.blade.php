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

        <!-- Course Cards -->
        @if($courses->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                @foreach($courses as $course)
                    @php
                        $state = $cardState($course);
                        $lessonCount = (int) ($course->lesson_rows ?: $course->lessons_count);
                    @endphp
                    <article wire:key="course-{{ $course->id }}" class="group bg-white rounded-2xl border border-[rgba(44,37,32,0.08)] overflow-hidden flex flex-col hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                        <!-- Image -->
                        <a href="{{ route('courses.detail', $course->slug) }}" class="relative block overflow-hidden aspect-[16/10] bg-[#2C2520]">
                            @if($course->image_url)
                                <img src="{{ $course->image_url }}" alt="{{ $course->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 text-[10px] font-bold tracking-wider uppercase text-[#C36720]">{{ $course->category }}</span>
                            @if(!$course->isReleased())
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#2C2520]/85 text-[10px] font-bold tracking-wider uppercase text-white">{{ __('site.courses_page.opens_on', ['date' => $course->release_label]) }}</span>
                            @elseif($state === 'owned')
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#2E7D32] text-[10px] font-bold tracking-wider uppercase text-white">{{ __('site.courses_page.enrolled_badge') }}</span>
                            @endif
                        </a>

                        <!-- Details -->
                        <div class="p-4 md:p-6 flex-1 flex flex-col">
                            <h3 class="font-['Cormorant_Garamond'] text-xl sm:text-2xl leading-snug text-[#2C2520] group-hover:text-[#D87C2E] transition-colors mb-2">
                                <a href="{{ route('courses.detail', $course->slug) }}">{{ $course->title }}</a>
                            </h3>
                            <p class="text-xs sm:text-[13px] text-[#6B5F56] leading-relaxed line-clamp-3 mb-4">{{ $course->excerpt }}</p>

                            <ul class="flex flex-wrap gap-1.5 mb-4 mt-auto text-[11px] text-[#5B524A]">
                                @if($lessonCount > 0)
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]">{{ trans_choice('site.courses_page.lessons_count', $lessonCount, ['count' => $lessonCount]) }}</li>
                                @endif
                                @if($course->duration)
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]">{{ $course->duration }}</li>
                                @endif
                                @if($course->level)
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]">{{ $course->level_label }}</li>
                                @endif
                                @if($course->language)
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]">{{ $course->language_label }}</li>
                                @endif
                                <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]">{{ $course->access_label }}</li>
                                @if($course->workbook_label)
                                    <li class="px-2.5 py-1 rounded-full bg-[rgba(216,124,46,0.08)] border border-[rgba(216,124,46,0.2)] text-[#C36720]">+ {{ $course->workbook_label }}</li>
                                @endif
                            </ul>
                        </div>

                        <!-- Price + button -->
                        <div class="px-4 pb-4 pt-3 md:px-6 md:pb-6 md:pt-4 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between" style="gap: 12px;">
                            <span class="font-['Cormorant_Garamond'] text-2xl md:text-3xl font-medium text-[#2C2520]">{{ $course->price_label }}</span>
                            @include('courses.partials.card-action', ['course' => $course, 'state' => $state])
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-[rgba(44,37,32,0.12)]">
                <h3 class="font-['Cormorant_Garamond'] text-2xl text-[#2C2520] mb-2">{{ __('site.courses_page.empty_title') }}</h3>
                <p class="text-sm text-[#6B5F56]">{{ __('site.courses_page.empty_desc') }}</p>
            </div>
        @endif

    </div>
</div>
