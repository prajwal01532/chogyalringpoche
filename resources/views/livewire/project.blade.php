@php
    $getSetting = function($key, $default = null) use ($settings) {
        $transKey = "site.projects_page.{$key}";
        if (App::getLocale() === 'zh' && Lang::has($transKey)) {
            return __($transKey);
        }
        return $settings[$key] ?? $default;
    };


    $stats = [
        (object) ['icon' => 'cap', 'value' => '1,250+', 'label' => 'Vocational Graduates', 'sub' => '(BIA Foundation)'],
        (object) ['icon' => 'people', 'value' => '320+', 'label' => 'Children Housed & Educated', 'sub' => '(Sertshang Home)'],
        (object) ['icon' => 'clinic', 'value' => '18,000+', 'label' => 'Patients Supported Through Disaster Relief', 'sub' => '(Yushu Medical Institute)'],
        (object) ['icon' => 'lotus', 'value' => '20+', 'label' => 'Years of Continuous Humanitarian Work', 'sub' => ''],
    ];

    $ctaOptions = [
        (object) ['icon' => 'heart', 'label' => 'Donate', 'href' => '/support-bia/donations'],
        (object) ['icon' => 'handshake', 'label' => 'Volunteer', 'href' => '/contact'],
        (object) ['icon' => 'pen', 'label' => 'Share Your Skills', 'href' => '/contact'],
    ];

@endphp

<div class="bg-[#FDFBF7] min-h-screen text-[#2C2520] font-['Inter']">

    <!-- ─── HERO ─── -->
    <section class="relative overflow-hidden bg-[#FDFBF7]">
        <!-- Hero Background Image with Soft Left Blur/Fade (Hidden on Mobile) -->
        <div class="hidden lg:block absolute inset-0 lg:left-auto lg:right-0 w-full lg:w-[56%]">
            <img src="{{ $getSetting('projects_hero_image', asset('images/project-banner.jpg')) }}" alt="Artisan at work" class="w-full h-full object-cover" loading="eager" fetchpriority="high" decoding="async" />
            <!-- Soft left-side gradient fade blending seamlessly into #FDFBF7 background -->
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to right, #FDFBF7 0%, rgba(253,251,247,0.88) 18%, rgba(253,251,247,0.45) 42%, transparent 70%);"></div>
        </div>

        <div class="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6 pt-3 sm:pt-12 pb-2 sm:pb-8">
            <div class="max-w-xl space-y-2 sm:space-y-4">
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase">{{ $getSetting('hero_label', __('site.projects_page.hero_label')) }}</span>
                <h1 class="font-['Cormorant_Garamond'] text-2xl sm:text-5xl font-light leading-[1.1] text-[#2C2520]">
                    {{ $getSetting('hero_title_line1', __('site.projects_page.hero_title_line1')) }}<br />
                    {{ $getSetting('hero_title_line2', __('site.projects_page.hero_title_line2')) }} <span class="italic text-[#D87C2E] font-normal">{{ $getSetting('hero_title_italic', __('site.projects_page.hero_title_italic')) }}</span>.
                </h1>
                <p class="text-xs sm:text-[15px] text-[#5C5248] leading-relaxed max-w-md">
                    {{ $getSetting('hero_desc', __('site.projects_page.hero_desc')) }}
                </p>
            </div>
        </div>
    </section>

    <!-- ─── PROJECTS GRID ─── -->
    @if(count($projects) > 0)
    <section class="py-2 sm:py-8 px-4 sm:px-6 max-w-[1200px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
            @foreach($projects as $slug => $project)
                @php
                    $titleKey = "site.projects_page.projects.{$slug}.title";
                    $descKey = "site.projects_page.projects.{$slug}.description";
                    $projectTitle = Lang::has($titleKey) ? __($titleKey) : $project->title;
                    
                    $descVal = is_array($project->description) ? ($project->description[0] ?? '') : $project->description;
                    $projectDesc = Lang::has($descKey) ? __($descKey) : $descVal;
                @endphp
                <div class="relative rounded-2xl border border-[rgba(44,37,32,0.08)] bg-[#FDFBF7] overflow-hidden flex flex-col h-full hover:shadow-lg transition-all duration-300 group">
                    <div class="relative w-full h-36 sm:h-56 overflow-hidden shrink-0">
                        <img src="{{ $project->image_url }}" alt="{{ $projectTitle }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                    </div>
                    <div class="p-3.5 sm:p-6 flex flex-col justify-between flex-grow gap-2 sm:gap-3">
                        <div class="space-y-1.5 sm:space-y-2">
                            <h3 class="font-['Cormorant_Garamond'] italic text-xl sm:text-2xl font-semibold leading-snug text-[#2C2520] group-hover:text-[#D87C2E] transition-colors flex items-center">{{ $projectTitle }}</h3>
                            <p class="text-xs sm:text-[13px] text-[#5C5248] leading-relaxed line-clamp-3">{{ $projectDesc }}</p>
                        </div>
                        <div class="pt-1 sm:pt-2">
                            <a href="{{ route('project.detail', $slug) }}" class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-semibold text-[#D87C2E] hover:text-[#C36720] transition mt-1">
                                {{ __('site.projects_page.learn_more') }}
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif


    <!-- ─── MEASURABLE IMPACT (STATS) ─── -->
    <section class="relative py-6 sm:py-12 px-4 sm:px-6 overflow-hidden">
        <img src="{{ $getSetting('projects_stats_banner', asset('images/banner.png')) }}" alt="" class="absolute inset-0 w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black/55"></div>

        <div class="relative z-10 max-w-[1200px] mx-auto space-y-6 sm:space-y-12">
            <div class="text-center space-y-2 sm:space-y-3">
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase">{{ $getSetting('stats_badge', __('site.projects_page.stats_badge')) }}</span>
                <h2 class="font-['Cormorant_Garamond'] text-2xl sm:text-5xl font-light text-white">
                    {{ $getSetting('stats_title_main', __('site.projects_page.stats_title_main')) }} <span class="italic text-[#D87C2E]">{{ $getSetting('stats_title_italic', __('site.projects_page.stats_title_italic')) }}</span>.
                </h2>
                <p class="text-xs sm:text-sm text-white/80">{{ $getSetting('stats_desc', __('site.projects_page.stats_desc')) }}</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y divide-white/15 lg:divide-y-0 lg:divide-x">
                @foreach($stats as $index => $stat)
                    @php
                        $statValueKey = "site.projects_page.stats.{$index}.value";
                        $statLabelKey = "site.projects_page.stats.{$index}.label";
                        $statSubKey = "site.projects_page.stats.{$index}.sub";
                        $statValue = Lang::has($statValueKey) ? __($statValueKey) : $stat->value;
                        $statLabel = Lang::has($statLabelKey) ? __($statLabelKey) : $stat->label;
                        $statSub = Lang::has($statSubKey) ? __($statSubKey) : $stat->sub;
                    @endphp
                    <div class="text-center space-y-1.5 sm:space-y-2 px-2 sm:px-4 py-4 lg:py-0">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 mx-auto rounded-full border border-white/25 flex items-center justify-center text-[#D87C2E]">
                            @switch($stat->icon)
                                @case('cap')
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/></svg>
                                    @break
                                @case('people')
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                                    @break
                                @case('clinic')
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v6m0 8v6M5 12H2m20 0h-3M7 7l-2-2m14 14l-2-2M17 7l2-2M5 19l2-2"/><circle cx="12" cy="12" r="4"/></svg>
                                    @break
                                @case('lotus')
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor"><path d="M12 2c1.2 2 3 3.2 3 5.5A3 3 0 0112 11a3 3 0 01-3-3.5C9 5.2 10.8 4 12 2zM4 13c1.6-1 3.4-1 5 0-1 1.6-1 3.4 0 5-1.6 1-3.4 1-5 0-1-1.6-1-3.4 0-5zm16 0c1 1.6 1 3.4 0 5-1.6 1-3.4 1-5 0-1-1.6-1-3.4 0-5 1.6-1 3.4-1 5 0zM12 13a4 4 0 014 4 4 4 0 01-8 0 4 4 0 014-4z"/></svg>
                                    @break
                            @endswitch
                        </div>
                        <span class="font-['Cormorant_Garamond'] text-3xl sm:text-5xl font-bold text-[#D87C2E] block">{{ $statValue }}</span>
                        <span class="text-[11px] sm:text-xs font-semibold text-white tracking-wide block">{{ $statLabel }}</span>
                        @if($statSub)
                            <p class="text-[10px] sm:text-[11px] text-white/70">{{ $statSub }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <p class="text-center text-[10px] sm:text-xs italic text-white/60">{{ $getSetting('stats_disclaimer', __('site.projects_page.stats_disclaimer')) }}</p>
        </div>
    </section>

    <!-- ─── WALK THE PATH WITH US ─── -->
    <section class="bg-white">
        <div class="py-8 sm:py-20 px-4 sm:px-6 max-w-[1200px] mx-auto text-center space-y-6 sm:space-y-8">
            <div class="space-y-2 sm:space-y-3">
                <h2 class="font-['Cormorant_Garamond'] text-2xl sm:text-5xl font-light text-[#2C2520]">{{ $getSetting('walk_title', __('site.projects_page.walk_title')) }}</h2>
                <p class="text-xs sm:text-sm text-[#5C5248]">{{ $getSetting('walk_desc', __('site.projects_page.walk_desc')) }}</p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                @foreach($ctaOptions as $index => $option)
                    @php
                        $ctaLabelKey = "site.projects_page.ctas.{$index}.label";
                        $ctaLabel = Lang::has($ctaLabelKey) ? __($ctaLabelKey) : $option->label;
                    @endphp
                    <a href="{{ $option->href }}" class="inline-flex items-center gap-2 px-6 py-2.5 sm:px-7 sm:py-3 rounded-full border border-[rgba(44,37,32,0.15)] bg-white text-xs sm:text-sm font-semibold text-[#2C2520] hover:border-[#D87C2E] hover:text-[#D87C2E] transition shadow-sm w-full sm:w-auto justify-center">
                        <span class="text-[#D87C2E]">
                            @switch($option->icon)
                                @case('heart')
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.6l-1-1a5.5 5.5 0 00-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 000-7.8z"/></svg>
                                    @break
                                @case('handshake')
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                                    @break
                                @case('pen')
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.85 0 114 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
                                    @break
                            @endswitch
                        </span>
                        {{ $ctaLabel }}
                    </a>
                @endforeach
            </div>

            <p class="text-xs sm:text-sm italic text-[#7E7367]">{{ $getSetting('walk_note', __('site.projects_page.walk_note')) }}</p>
        </div>
    </section>

</div>