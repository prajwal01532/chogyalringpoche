@php
    $enrolUrl = $course->enrollment_url ?: route('contact');
    $enrolExternal = (bool) $course->enrollment_url;
    $details = array_filter([
        __('site.courses_page.instructor_label') => $course->instructor,
        __('site.courses_page.starts_label') => $course->start_label,
        __('site.courses_page.ends_label') => $course->end_date ? (app()->getLocale() === 'zh' ? $course->end_date->format('Y年m月d日') : $course->end_date->format('M d, Y')) : null,
        __('site.courses_page.duration_label') => $course->duration,
        __('site.courses_page.lessons_label') => $lessons->count() ?: $course->lessons_count,
        __('site.courses_page.schedule_label') => $course->schedule,
        __('site.courses_page.format_label') => $course->format_label,
        __('site.courses_page.location_label') => in_array($course->format, ['in_person', 'hybrid']) ? $course->location : null,
        __('site.courses_page.level_label') => $course->level_label,
        __('site.courses_page.language_label') => $course->language_label,
    ], fn ($v) => $v !== null && $v !== '');
@endphp

<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-12 md:py-20">
    <div class="max-w-[1200px] mx-auto px-6">

        <!-- Back Link -->
        <div class="mb-8">
            <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
                {{ __('site.courses_page.back_to_all') }}
            </a>
        </div>

        <!-- Title -->
        <header class="mb-12 max-w-4xl">
            <div class="flex items-center gap-3 text-xs font-semibold tracking-wider text-[#D87C2E] uppercase mb-4">
                <span>{{ $course->category }}</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                <span class="text-[#8A7860]">{{ $course->format_label }}</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                <span class="text-[#8A7860]">{{ $course->level_label }}</span>
            </div>
            <h1 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl md:text-6xl font-medium leading-[1.1] text-[#2C2520] mb-6">
                {{ $course->title }}
            </h1>
            <p class="text-lg text-[#6B5F56] leading-relaxed font-light italic">
                {{ $course->excerpt }}
            </p>
        </header>

        <!-- Player: the selected lesson, else the intro video, else the cover image -->
        @if($activeLesson && $activeLesson->embed_url)
            <div class="mb-4 rounded-2xl overflow-hidden aspect-video bg-[#2C2520] shadow-sm" wire:key="player-{{ $activeLesson->id }}">
                <iframe
                    src="{{ $activeLesson->embed_url }}"
                    title="{{ $activeLesson->title }}"
                    class="w-full h-full"
                    style="border: 0;"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                    allowfullscreen
                ></iframe>
            </div>
            <div class="mb-12">
                <p class="text-[11px] font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-1">
                    {{ __('site.courses_page.now_playing') }} · {{ __('site.courses_page.lesson_n', ['n' => $lessons->search(fn ($l) => $l->id === $activeLesson->id) + 1]) }}
                </p>
                <h2 class="font-['Cormorant_Garamond'] text-2xl md:text-3xl text-[#2C2520]">{{ $activeLesson->title }}</h2>
                @if($activeLesson->description)
                    <p class="mt-2 text-[#6B5F56] leading-relaxed">{{ $activeLesson->description }}</p>
                @endif
                @if($progress)
                    @php $isDone = $progress['completed_ids']->contains($activeLesson->id); @endphp
                    <button type="button" wire:click="toggleComplete({{ $activeLesson->id }})"
                            style="margin-top: 16px; display: inline-flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; padding: 10px 18px; border-radius: 10px; cursor: pointer; {{ $isDone ? 'background: #EAF5EC; color: #2E7D32; border: 1px solid #A5D6A7;' : 'background: #D87C2E; color: #fff; border: 0;' }}">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12" /></svg>
                        {{ $isDone ? __('site.account.completed') : __('site.account.mark_complete') }}
                    </button>
                @endif
            </div>
        @elseif($course->youtube_id)
            <div class="mb-12 rounded-2xl overflow-hidden aspect-[16/10] bg-[#2C2520] shadow-sm">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/{{ $course->youtube_id }}"
                    title="{{ $course->title }}"
                    class="w-full h-full"
                    style="border: 0;"
                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    loading="lazy"
                ></iframe>
            </div>
        @elseif($course->image_path)
            <div class="mb-12 rounded-2xl overflow-hidden aspect-[21/9] bg-[#2C2520] shadow-sm">
                <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover opacity-90" />
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

            <!-- Description -->
            <article class="lg:col-span-8">
                @if($lessons->isNotEmpty())
                    <section id="lessons" class="mb-12">
                        <div class="flex items-baseline justify-between mb-4" style="gap: 16px;">
                            <h3 class="font-['Cormorant_Garamond'] text-3xl text-[#2C2520]">{{ __('site.courses_page.lessons_heading') }}</h3>
                            <span class="text-xs text-[#8A7860]">
                                @if($progress)
                                    {{ __('site.account.lessons_done', ['done' => $progress['done'], 'total' => $progress['total']]) }}@if($progress['time_left']) · {{ __('site.account.time_left', ['time' => $progress['time_left']]) }}@endif
                                @else
                                    {{ trans_choice('site.courses_page.lessons_summary', $lessons->count(), ['count' => $lessons->count(), 'free' => $lessons->where('is_free', true)->count()]) }}
                                @endif
                            </span>
                        </div>

                        <ol class="border border-[rgba(44,37,32,0.08)] rounded-2xl overflow-hidden bg-white">
                            @foreach($lessons as $i => $lesson)
                                @php
                                    $unlocked = $lesson->isUnlockedFor($viewer, $student);
                                    $isActive = $activeLesson && $activeLesson->id === $lesson->id;
                                @endphp
                                <li wire:key="lesson-{{ $lesson->id }}" class="{{ !$loop->last ? 'border-b border-[rgba(44,37,32,0.06)]' : '' }}">
                                    <button type="button" wire:click="playLesson({{ $lesson->id }})"
                                        class="w-full flex items-center text-left px-5 py-4 transition-colors {{ $isActive ? 'bg-[#FAF3EA]' : 'hover:bg-[#FAF8F5]' }}"
                                        style="gap: 16px;">
                                        @php $lessonDone = $progress && $progress['completed_ids']->contains($lesson->id); @endphp
                                        <span class="flex-none w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold {{ $unlocked ? 'bg-[#D87C2E] text-white' : 'bg-[#EFEAE3] text-[#8A7860]' }}" @if($lessonDone) style="background: #2E7D32;" @endif>
                                            @if($lessonDone)
                                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12" /></svg>
                                            @elseif($unlocked)
                                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor"><polygon points="7 4 20 12 7 20 7 4" /></svg>
                                            @else
                                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg>
                                            @endif
                                        </span>
                                        <span class="flex-1 min-w-0">
                                            <span class="block text-[10px] font-semibold tracking-wider uppercase text-[#8A7860]">{{ __('site.courses_page.lesson_n', ['n' => $i + 1]) }}</span>
                                            <span class="block text-[15px] font-medium text-[#2C2520] truncate">{{ $lesson->title }}</span>
                                        </span>
                                        @if($lesson->duration)
                                            <span class="flex-none text-xs text-[#8A7860]">{{ $lesson->duration }}</span>
                                        @endif
                                        <span class="flex-none text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded-full {{ $lesson->is_free ? 'bg-[rgba(216,124,46,0.12)] text-[#C36720]' : 'bg-[#EFEAE3] text-[#8A7860]' }}">
                                            {{ $lesson->is_free ? __('site.courses_page.free_preview') : __('site.courses_page.subscribers') }}
                                        </span>
                                    </button>

                                    @if($lockedLesson && $lockedLesson->id === $lesson->id && $canBuy)
                                        <div class="mx-5 mb-4 p-4 rounded-xl bg-[#FAF8F5] border border-[rgba(216,124,46,0.25)]">
                                            <p class="text-sm text-[#4A4038] mb-3">{{ __('site.courses_page.locked_message') }}</p>
                                            <div style="max-width: 360px;">
                                                @include('courses.partials.buy-form', ['formId' => 'buy-lesson'])
                                            </div>
                                        </div>
                                    @elseif($lockedLesson && $lockedLesson->id === $lesson->id)
                                        <div class="mx-5 mb-4 p-4 rounded-xl bg-[#FAF8F5] border border-[rgba(216,124,46,0.25)] flex flex-col sm:flex-row sm:items-center sm:justify-between" style="gap: 12px;">
                                            <p class="text-sm text-[#4A4038]">{{ __('site.courses_page.locked_message') }}</p>
                                            <a href="{{ $enrolUrl }}" @if($enrolExternal) target="_blank" rel="noopener" @endif
                                               style="flex: none; text-align: center; background: #D87C2E; color: #fff; font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 10px 18px; border-radius: 10px;">
                                                {{ __('site.courses_page.subscribe_unlock') }}
                                            </a>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif

                <div class="prose prose-stone max-w-none text-[#4A4038] text-base sm:text-lg leading-relaxed space-y-6">
                    {!! $course->content !!}
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-10">

                <!-- Enrol Card -->
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{{ __('site.courses_page.price_label') }}</h4>
                    <p class="font-['Cormorant_Garamond'] text-4xl font-medium text-[#2C2520] mb-6">{{ $course->price_label }}</p>
                    @if($endedPurchase && $endedPurchase->isExpired())
                        <p class="text-sm mb-4 p-3 rounded-xl" style="background: #FDECEA; color: #8C1D18;">
                            {{ __('site.account.access_ended_notice', ['date' => app()->getLocale() === 'zh' ? $endedPurchase->expires_at->format('Y年m月d日') : $endedPurchase->expires_at->format('M d, Y')]) }}
                        </p>
                    @endif
                    @if(session('purchase_error'))
                        <p class="text-sm mb-4" style="color: #B42318;">{{ session('purchase_error') }}</p>
                    @endif
                    @if($ownsCourse)
                        <p class="text-sm text-[#4A4038] mb-4">{{ session('purchase_success') ? __('site.courses_page.purchase_thanks') : __('site.courses_page.you_own_course') }}</p>
                        @if($progress)
                            <div class="h-2 rounded-full bg-[#EFEAE3] overflow-hidden mb-2"><div class="h-full rounded-full bg-[#D87C2E]" style="width: {{ $progress['percent'] }}%;"></div></div>
                            <p class="text-xs text-[#8A7860] mb-4">{{ $progress['percent'] }}% · {{ __('site.account.lessons_done', ['done' => $progress['done'], 'total' => $progress['total']]) }}</p>
                        @endif
                        <a href="#lessons"
                           style="display: block; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 24px; border-radius: 12px;">
                            {{ __('site.courses_page.start_watching') }}
                        </a>
                        <a href="{{ route('student.courses') }}" class="block text-center text-xs mt-3" style="color: #C36720; text-decoration: underline;">{{ __('site.courses_page.my_courses') }}</a>
                    @elseif(!$isReleased)
                        <div style="text-align: center; background: #EFEAE3; color: #6B5F56; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px;">
                            {{ __('site.courses_page.opens_on', ['date' => $course->release_label]) }}
                        </div>
                        <p class="text-xs text-[#8A7860] mt-3" style="text-align: center;">{{ __('site.courses_page.coming_soon_note') }}</p>
                    @elseif($canBuy)
                        @include('courses.partials.buy-form', ['formId' => 'buy-sidebar'])
                    @else
                    <a href="{{ $enrolUrl }}" @if($enrolExternal) target="_blank" rel="noopener" @endif
                       style="display: block; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 24px; border-radius: 12px;">
                        {{ $enrolExternal ? __('site.courses_page.enrol_now') : __('site.courses_page.enquire') }}
                    </a>
                    @endif
                    @if($canDownloadWorkbook)
                        <a href="{{ route('courses.workbook', $course->slug) }}"
                           style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 14px; border: 1px solid #D87C2E; color: #C36720; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 12px 18px; border-radius: 12px;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v12" /><polyline points="7 10 12 15 17 10" /><path d="M5 21h14" /></svg>
                            {{ __('site.courses_page.download_workbook') }}
                        </a>
                        @if($viewer && !$ownsCourse)
                            <p class="text-xs text-[#8A7860] mt-2" style="text-align: center;">{{ __('site.courses_page.workbook_admin_note') }}</p>
                        @endif
                    @elseif($workbookLocked)
                        <a href="{{ $student ? '#lessons' : route('student.sign-in', ['course' => $course->slug]) }}"
                           title="{{ __('site.courses_page.workbook_locked_note') }}"
                           style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 14px; border: 1px dashed rgba(44,37,32,0.2); background: #FAF8F5; color: #8A7860; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 12px 18px; border-radius: 12px;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg>
                            {{ __('site.courses_page.workbook_locked') }}
                        </a>
                        <p class="text-xs text-[#8A7860] mt-2" style="text-align: center;">{{ __('site.courses_page.workbook_locked_note') }}</p>
                    @endif
                </div>

                <!-- What's included -->
                @php
                    $lessonTotal = $lessons->count() ?: (int) $course->lessons_count;
                    $included = array_filter([
                        $lessonTotal ? trans_choice('site.courses_page.included_lessons', $lessonTotal, ['count' => $lessonTotal]) . ($course->duration ? ' · ' . $course->duration : '') : null,
                        $course->workbook_label ? __('site.courses_page.included_workbook', ['label' => $course->workbook_label]) . ($workbookLocked ? ' 🔒' : '') : null,
                        __('site.courses_page.included_access') . ' · ' . $course->access_label,
                    ]);
                @endphp
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{{ __('site.courses_page.included_heading') }}</h4>
                    <ul class="space-y-3">
                        @foreach($included as $item)
                            <li class="flex text-sm text-[#4A4038]" style="gap: 10px;">
                                <svg viewBox="0 0 24 24" class="w-4 h-4 flex-none mt-0.5" fill="none" stroke="#D87C2E" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Details Card -->
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{{ __('site.courses_page.details_label') }}</h4>
                    <ul class="space-y-4">
                        @foreach($details as $label => $value)
                            <li class="flex justify-between items-center text-xs pb-3 border-b border-[rgba(44,37,32,0.06)]" style="gap: 16px;">
                                <span class="text-[#8A7860] font-medium">{{ $label }}</span>
                                <span class="text-[#2C2520] font-semibold" style="text-align: right;">{{ $value }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-2">
                    <a href="{{ route('courses.index') }}" class="w-full justify-center inline-flex items-center gap-2 px-6 py-3 border border-[rgba(44,37,32,0.12)] text-xs font-semibold text-[#2C2520] hover:border-[#D87C2E] hover:text-[#D87C2E] rounded-xl transition-all uppercase tracking-wider">
                        {{ __('site.courses_page.explore_all') }}
                    </a>
                </div>
            </aside>
        </div>

        <!-- Related Courses -->
        @if($relatedCourses->count() > 0)
            <div class="mt-20 pt-16 border-t border-[rgba(44,37,32,0.08)]">
                <span class="block text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-8">{{ __('site.courses_page.related_courses') }}</span>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedCourses as $rel)
                        <article class="bg-white rounded-xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                            <div>
                                @if($rel->image_path)
                                    <a href="{{ route('courses.detail', $rel->slug) }}" class="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                                        <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                                    </a>
                                @endif
                                <div class="p-5">
                                    <div class="flex items-center gap-2 text-[10px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2">
                                        <span>{{ $rel->category }}</span>
                                    </div>
                                    <h4 class="font-['Cormorant_Garamond'] text-xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-2">
                                        <a href="{{ route('courses.detail', $rel->slug) }}">{{ $rel->title }}</a>
                                    </h4>
                                </div>
                            </div>
                            <div class="px-5 pb-5 pt-3 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between">
                                <span class="text-[9px] text-[#8A7860]">{{ $rel->start_label }}</span>
                                <a href="{{ route('courses.detail', $rel->slug) }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                                    {{ __('site.courses_page.view') }}
                                    <svg viewBox="0 0 24 24" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
