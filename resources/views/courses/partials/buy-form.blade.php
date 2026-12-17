{{-- Buy button for one course. Needs $course, $student (nullable) and $formId (unique on the page).
     Buying needs an account, so a guest gets a sign-in button that brings them back to this course. --}}
@if($student)
<form method="POST" action="{{ route('courses.buy', $course->slug) }}" style="display: flex; flex-direction: column; gap: 10px;">
    @csrf
    <button type="submit"
            style="display: block; width: 100%; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px; border: 0; cursor: pointer;">
        {{ __('site.courses_page.buy_button', ['price' => $course->price_label]) }}
    </button>
    <p style="font-size: 11px; color: #8A7860; margin: 0; text-align: center;">{{ __('site.courses_page.buy_note', ['access' => $course->access_label]) }}</p>
</form>
@else
<div style="display: flex; flex-direction: column; gap: 10px;">
    <a href="{{ route('student.sign-in', ['course' => $course->slug]) }}"
       style="display: block; width: 100%; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 24px; border-radius: 12px;">
        {{ __('site.account.sign_in_to_enroll_button') }}
    </a>
    <p style="font-size: 11px; color: #8A7860; margin: 0; text-align: center;">{{ __('site.account.sign_in_to_enroll') }}</p>
    <a href="{{ route('student.register', ['course' => $course->slug]) }}" style="font-size: 12px; color: #C36720; text-align: center; text-decoration: underline;">
        {{ __('site.account.create_account') }}
    </a>
</div>
@endif
