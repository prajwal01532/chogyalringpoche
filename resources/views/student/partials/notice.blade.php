@if(session('account_notice'))
    <div class="p-4 rounded-xl bg-[#FAF3EA] border border-[rgba(216,124,46,0.25)] text-sm text-[#4A4038] mb-6">{{ session('account_notice') }}</div>
@endif
@if(session('sign_in_sent'))
    <div class="p-4 rounded-xl bg-[#FAF3EA] border border-[rgba(216,124,46,0.25)] text-sm text-[#4A4038] mb-6">
        {{ __('site.courses_page.sign_in_sent', ['email' => session('sign_in_sent')]) }}
    </div>
@endif
