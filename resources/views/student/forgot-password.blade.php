<x-layouts.app :title="__('site.account.forgot_title')" :description="__('site.account.forgot_desc')">
<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
    <div class="max-w-[480px] mx-auto px-6">
        <h1 class="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-4 text-center">{{ __('site.account.forgot_title') }}</h1>
        <p class="text-[#6B5F56] leading-relaxed mb-8 text-center">{{ __('site.account.forgot_desc') }}</p>

        @include('student.partials.notice')

        <form method="POST" action="{{ route('student.password.email') }}" class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @include('student.partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('site.account.email'), 'value' => old('email'), 'autocomplete' => 'email'])
            <button type="submit" style="width: 100%; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px; border: 0; cursor: pointer;">{{ __('site.account.forgot_button') }}</button>
            <a href="{{ route('student.sign-in') }}" class="text-sm text-center" style="color: #C36720; text-decoration: underline;">{{ __('site.account.back_to_sign_in') }}</a>
        </form>
    </div>
</div>
</x-layouts.app>
