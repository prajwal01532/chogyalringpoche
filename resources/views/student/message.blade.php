<x-layouts.app :title="$msg->subject" :description="$msg->subject">
<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-12 md:py-20">
    <div class="max-w-[720px] mx-auto px-6">
        <a href="{{ route('student.courses') }}#messages" class="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] mb-8">
            ← {{ __('site.account.back_dashboard') }}
        </a>
        <article class="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] p-6 md:p-10">
            <p class="text-xs text-[#8A7860] mb-2">
                @php $sentAt = $msg->created_at->copy()->timezone(\App\Support\BrowserTimezone::get()); @endphp
                <time datetime="{{ $msg->created_at->toIso8601String() }}">{{ app()->getLocale() === 'zh' ? $sentAt->format('Y年m月d日 H:i') : $sentAt->format('M d, Y · g:i A') }}</time> · Chogyal Rinpoche
            </p>
            <p class="text-[#4A4038] mb-3">{{ \App\Models\StudentMessage::greeting($student) }}</p>
            <h1 class="font-['Cormorant_Garamond'] text-3xl md:text-4xl font-bold leading-tight mb-6">{{ $msg->subject }}</h1>
            <div class="text-[#4A4038] leading-relaxed">{!! nl2br(e($msg->body)) !!}</div>
        </article>
    </div>
</div>
</x-layouts.app>
