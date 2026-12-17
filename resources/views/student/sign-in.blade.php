<x-layouts.app :title="__('site.account.sign_in_title')" :description="__('site.account.sign_in_desc')">
<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
    <div class="max-w-[480px] mx-auto px-6">
        <h1 class="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-4 text-center">{{ __('site.account.sign_in_title') }}</h1>
        <p class="text-[#6B5F56] leading-relaxed mb-8 text-center">{{ __('site.account.sign_in_desc') }}</p>

        @include('student.partials.notice')

        {{-- Email + password --}}
        <form method="POST" action="{{ route('student.login') }}" class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @if($course)
                <input type="hidden" name="course" value="{{ $course }}">
            @endif
            @include('student.partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('site.account.email'), 'value' => old('email'), 'autocomplete' => 'email', 'formId' => 'login'])
            @include('student.partials.field', ['name' => 'password', 'type' => 'password', 'label' => __('site.account.password'), 'autocomplete' => 'current-password', 'formId' => 'login'])
            <div class="flex items-center justify-between text-xs" style="gap: 12px;">
                <label class="flex items-center text-[#6B5F56]" style="gap: 6px;"><input type="checkbox" name="remember" value="1" checked> {{ __('site.account.remember') }}</label>
                <a href="{{ route('student.password.request') }}" style="color: #C36720; text-decoration: underline;">{{ __('site.account.forgot') }}</a>
            </div>
            <button type="submit" style="width: 100%; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px; border: 0; cursor: pointer;">{{ __('site.account.sign_in_button') }}</button>
            <p class="text-sm text-center text-[#6B5F56]" style="margin: 0;">
                {{ __('site.account.no_account') }}
                <a href="{{ route('student.register', array_filter(['course' => $course])) }}" style="color: #C36720; font-weight: 600; text-decoration: underline;">{{ __('site.account.create_account') }}</a>
            </p>
        </form>

        {{-- One-time link by email (buyers who never set a password) --}}
        <div class="flex items-center my-8 text-[11px] uppercase tracking-wider text-[#8A7860]" style="gap: 12px;">
            <span class="flex-1 h-px bg-[rgba(44,37,32,0.1)]"></span>{{ __('site.account.or') }}<span class="flex-1 h-px bg-[rgba(44,37,32,0.1)]"></span>
        </div>
        <form method="POST" action="{{ route('student.sign-in.send') }}" class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @if($course)
                <input type="hidden" name="course" value="{{ $course }}">
            @endif
            <p class="text-sm text-[#6B5F56]" style="margin: 0;">{{ __('site.account.link_desc') }}</p>
            @include('student.partials.field', ['name' => 'link_email', 'type' => 'email', 'label' => __('site.account.email'), 'value' => old('link_email'), 'autocomplete' => 'email', 'formId' => 'link'])
            <button type="submit" style="width: 100%; background: #fff; color: #C36720; border: 1px solid #D87C2E; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 13px 24px; border-radius: 12px; cursor: pointer;">{{ __('site.courses_page.sign_in_button') }}</button>
        </form>
    </div>
</div>
</x-layouts.app>
