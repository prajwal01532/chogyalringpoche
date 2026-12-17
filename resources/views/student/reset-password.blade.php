<x-layouts.app :title="__('site.account.reset_title')" :description="__('site.account.reset_title')">
<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
    <div class="max-w-[480px] mx-auto px-6">
        <h1 class="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-8 text-center">{{ __('site.account.reset_title') }}</h1>

        <form method="POST" action="{{ route('student.password.update') }}" class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            @include('student.partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('site.account.email'), 'value' => old('email', $email), 'autocomplete' => 'email'])
            @include('student.partials.field', ['name' => 'password', 'type' => 'password', 'label' => __('site.account.new_password'), 'autocomplete' => 'new-password', 'help' => __('site.account.password_help')])
            @include('student.partials.field', ['name' => 'password_confirmation', 'type' => 'password', 'label' => __('site.account.password_confirm'), 'autocomplete' => 'new-password'])
            <button type="submit" style="width: 100%; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px; border: 0; cursor: pointer;">{{ __('site.account.reset_button') }}</button>
        </form>
    </div>
</div>
</x-layouts.app>
