@php
    $pTitle = __('site.blog_page.posts.' . $post->slug . '.title');
    if ($pTitle === 'site.blog_page.posts.' . $post->slug . '.title') {
        $pTitle = $post->title;
    }
    
    $pExcerpt = __('site.blog_page.posts.' . $post->slug . '.excerpt');
    if ($pExcerpt === 'site.blog_page.posts.' . $post->slug . '.excerpt') {
        $pExcerpt = $post->excerpt;
    }

    $pContent = __('site.blog_page.posts.' . $post->slug . '.content');
    if ($pContent === 'site.blog_page.posts.' . $post->slug . '.content') {
        $pContent = $post->content;
    }

    $pCatSlug = Str::slug($post->category, '_');
    $pCatName = __('site.blog_page.categories.' . $pCatSlug);
    if ($pCatName === 'site.blog_page.categories.' . $pCatSlug) {
        $pCatName = $post->category;
    }

    $pReadingTimeVal = $post->reading_time;
    if (app()->getLocale() === 'zh') {
        $pReadingTimeVal = str_replace('min', '分钟', $pReadingTimeVal);
        $pReadingTimeText = $pReadingTimeVal . ' ' . __('site.blog_page.read_suffix');
    } else {
        $pReadingTimeText = $pReadingTimeVal . ' ' . __('site.blog_page.read_suffix');
    }

    $pDate = app()->getLocale() === 'zh'
        ? $post->published_at->format('Y年m月d日')
        : $post->published_at->format('F d, Y');
@endphp

<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-12 md:py-20">
    <div class="max-w-[1200px] mx-auto px-6">
        
        <!-- Breadcrumbs & Back Link -->
        <div class="mb-8">
            <a href="/blogs" class="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
                {{ __('site.blog_page.back_to_all') }}
            </a>
        </div>

        <!-- Hero Title Section -->
        <header class="mb-12 max-w-4xl">
            <div class="flex items-center gap-3 text-xs font-semibold tracking-wider text-[#D87C2E] uppercase mb-4">
                <span>{{ $pCatName }}</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                <span class="text-[#8A7860] lowercase">{{ $pReadingTimeText }}</span>
            </div>
            <h1 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl md:text-6xl font-medium leading-[1.1] text-[#2C2520] mb-6">
                {{ $pTitle }}
            </h1>
            <p class="text-lg text-[#6B5F56] leading-relaxed font-light italic">
                {{ $pExcerpt }}
            </p>
        </header>

        <!-- Main Featured Image -->
        @if($post->image_path)
            <div class="mb-12 rounded-2xl overflow-hidden aspect-[21/9] bg-[#2C2520] shadow-sm">
                <img 
                    src="{{ $post->image_url }}" 
                    alt="{{ $pTitle }}" 
                    class="w-full h-full object-cover opacity-90"
                />
            </div>
        @endif

        <!-- Content & Sidebar Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
            
            <!-- Article Body (Columns 1 to 8) -->
            <article class="lg:col-span-8">
                <!-- Drop-cap container -->
                <div class="prose prose-stone max-w-none text-[#4A4038] text-base sm:text-lg leading-relaxed space-y-6">
                    <!-- Custom drop-cap styling applied to the first paragraph -->
                    <div class="[&>p:first-of-type]:first-letter:float-left [&>p:first-of-type]:first-letter:text-6xl [&>p:first-of-type]:first-letter:font-serif [&>p:first-of-type]:first-letter:mr-3 [&>p:first-of-type]:first-letter:text-[#D87C2E] [&>p:first-of-type]:first-letter:font-bold [&>p:first-of-type]:first-letter:leading-none">
                        {!! $pContent !!}
                    </div>
                </div>
                
                <!-- Share Widget -->
                <div class="mt-12 pt-8 border-t border-[rgba(44,37,32,0.08)] flex flex-col sm:flex-row items-center justify-between gap-4">
                    <span class="text-xs font-semibold tracking-wider text-[#8A7860] uppercase">{{ __('site.blog_page.share_reflection') }}</span>
                    <div class="flex items-center gap-3">
                        <a href="#" class="w-9 h-9 rounded-full border border-[rgba(44,37,32,0.1)] flex items-center justify-center text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E] transition-all">
                            <span class="sr-only">Facebook</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-full border border-[rgba(44,37,32,0.1)] flex items-center justify-center text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E] transition-all">
                            <span class="sr-only">Twitter</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');" class="w-9 h-9 rounded-full border border-[rgba(44,37,32,0.1)] flex items-center justify-center text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E] transition-all cursor-pointer">
                            <span class="sr-only">Copy link</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                        </button>
                    </div>
                </div>
            </article>

            <!-- Sidebar (Columns 9 to 12) -->
            <aside class="lg:col-span-4 space-y-10">
                
                <!-- Author Card -->
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{{ __('site.blog_page.author_label') }}</h4>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-[#EAE3D8] flex items-center justify-center text-sm font-bold text-[#D87C2E]">
                            CR
                        </div>
                        <div>
                            <h5 class="text-sm font-semibold text-[#2C2520]">{{ $post->author }}</h5>
                            <p class="text-xs text-[#8A7860]">{{ __('site.blog_page.author_subtitle') }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-[#6B5F56] leading-relaxed">
                        {{ __('site.blog_page.author_desc') }}
                    </p>
                </div>

                <!-- Post Metadata Card -->
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4">{{ __('site.blog_page.details_label') }}</h4>
                    <ul class="space-y-4">
                        <li class="flex justify-between items-center text-xs pb-3 border-b border-[rgba(44,37,32,0.06)]">
                            <span class="text-[#8A7860] font-medium">{{ __('site.blog_page.published_label') }}</span>
                            <span class="text-[#2C2520] font-semibold">{{ $pDate }}</span>
                        </li>
                        <li class="flex justify-between items-center text-xs pb-3 border-b border-[rgba(44,37,32,0.06)]">
                            <span class="text-[#8A7860] font-medium">{{ __('site.blog_page.reading_time_label') }}</span>
                            <span class="text-[#2C2520] font-semibold">{{ $pReadingTimeVal }}</span>
                        </li>
                        <li class="flex justify-between items-center text-xs">
                            <span class="text-[#8A7860] font-medium">{{ __('site.blog_page.category_label') }}</span>
                            <span class="px-2.5 py-1 rounded bg-[rgba(216,124,46,0.1)] text-[#D87C2E] font-semibold">{{ $pCatName }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Back Action -->
                <div class="pt-2">
                    <a href="/blogs" class="w-full justify-center inline-flex items-center gap-2 px-6 py-3 border border-[rgba(44,37,32,0.12)] text-xs font-semibold text-[#2C2520] hover:border-[#D87C2E] hover:text-[#D87C2E] rounded-xl transition-all uppercase tracking-wider">
                        {{ __('site.blog_page.explore_all') }}
                    </a>
                </div>

            </aside>
        </div>

        <!-- Related Articles Section -->
        @if($relatedPosts->count() > 0)
            <div class="mt-20 pt-16 border-t border-[rgba(44,37,32,0.08)]">
                <span class="block text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-8">{{ __('site.blog_page.related_articles') }}</span>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $relPost)
                        @php
                            $rTitle = __('site.blog_page.posts.' . $relPost->slug . '.title');
                            if ($rTitle === 'site.blog_page.posts.' . $relPost->slug . '.title') {
                                $rTitle = $relPost->title;
                            }
                            $rCatSlug = Str::slug($relPost->category, '_');
                            $rCatName = __('site.blog_page.categories.' . $rCatSlug);
                            if ($rCatName === 'site.blog_page.categories.' . $rCatSlug) {
                                $rCatName = $relPost->category;
                            }
                            $rDate = app()->getLocale() === 'zh'
                                ? $relPost->published_at->format('Y年m月d日')
                                : $relPost->published_at->format('M d, Y');
                        @endphp
                        <article class="bg-white rounded-xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                            <div>
                                @if($relPost->image_path)
                                    <a href="{{ route('blog.detail', $relPost->slug) }}" class="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                                        <img 
                                            src="{{ $relPost->image_url }}" 
                                            alt="{{ $rTitle }}" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90"
                                        />
                                    </a>
                                @endif
                                <div class="p-5">
                                    <div class="flex items-center gap-2 text-[10px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2">
                                        <span>{{ $rCatName }}</span>
                                    </div>
                                    <h4 class="font-['Cormorant_Garamond'] text-xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-2">
                                        <a href="{{ route('blog.detail', $relPost->slug) }}">{{ $rTitle }}</a>
                                    </h4>
                                </div>
                            </div>
                            <div class="px-5 pb-5 pt-3 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between">
                                <span class="text-[9px] text-[#8A7860]">{{ $rDate }}</span>
                                <a href="{{ route('blog.detail', $relPost->slug) }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                                    {{ __('site.blog_page.read') }}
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
