<x-layouts.app :title="__('site.account.register_title')" :description="__('site.account.register_desc')">
<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
    <div class="max-w-[480px] mx-auto px-6">
        <h1 class="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-4 text-center">{{ __('site.account.register_title') }}</h1>
        <p class="text-[#6B5F56] leading-relaxed mb-8 text-center">{{ __('site.account.register_desc') }}</p>

        <form method="POST" action="{{ route('student.register.store') }}" class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @if(request('course'))
                <input type="hidden" name="course" value="{{ request('course') }}">
            @endif
            @include('student.partials.field', ['name' => 'name', 'label' => __('site.account.name'), 'value' => old('name'), 'autocomplete' => 'name'])
            @include('student.partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('site.account.email'), 'value' => old('email'), 'autocomplete' => 'email'])
            @include('student.partials.field', ['name' => 'password', 'type' => 'password', 'label' => __('site.account.password'), 'autocomplete' => 'new-password', 'help' => __('site.account.password_help')])
            @include('student.partials.field', ['name' => 'password_confirmation', 'type' => 'password', 'label' => __('site.account.password_confirm'), 'autocomplete' => 'new-password'])
            <button type="submit" style="width: 100%; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px; border: 0; cursor: pointer;">{{ __('site.account.register_button') }}</button>
            <p class="text-sm text-center text-[#6B5F56]" style="margin: 0;">
                {{ __('site.account.have_account') }}
                <a href="{{ route('student.sign-in', array_filter(['course' => request('course')])) }}" style="color: #C36720; font-weight: 600; text-decoration: underline;">{{ __('site.account.sign_in_title') }}</a>
            </p>
        </form>
    </div>
</div>
</x-layouts.app>
