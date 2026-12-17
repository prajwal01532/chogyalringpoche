<x-layouts.app :title="$msg->subject" :description="$msg->subject">
<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-12 md:py-20">
    <div class="max-w-[720px] mx-auto px-6">
        <a href="{{ route('student.courses') }}#messages" class="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] mb-8">
            ← {{ __('site.account.back_dashboard') }}
        </a>
        <article class="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] p-6 md:p-10">
            <p class="text-xs text-[#8A7860] mb-2">
                {{ app()->getLocale() === 'zh' ? $msg->created_at->format('Y年m月d日 H:i') : $msg->created_at->format('M d, Y · H:i') }} · Chogyal Rinpoche
            </p>
            <h1 class="font-['Cormorant_Garamond'] text-3xl md:text-4xl font-medium leading-tight mb-6">{{ $msg->subject }}</h1>
            <div class="text-[#4A4038] leading-relaxed">{!! nl2br(e($msg->body)) !!}</div>
        </article>
    </div>
</div>
</x-layouts.app>
