{{--
    The single button on a catalogue card. Needs $course and $state:
    owned → continue watching · buy → "Enroll Now" (signed in: Dodo checkout, guest: sign-in page) · soon → opening date · view → course page
--}}
@php
    $btn = 'display: inline-flex; align-items: center; justify-content: center; gap: 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 11px 18px; border-radius: 10px; white-space: nowrap;';
@endphp
@switch($state)
    @case('owned')
        <a href="{{ route('courses.detail', $course->slug) }}" style="{{ $btn }} background: #2C2520; color: #fff;">
            {{ __('site.courses_page.continue_course') }}
        </a>
        @break
    @case('buy')
        @if(\Illuminate\Support\Facades\Auth::guard('student')->check())
            <form method="POST" action="{{ route('courses.buy', $course->slug) }}" style="margin: 0;">
                @csrf
                <button type="submit" style="{{ $btn }} background: #D87C2E; color: #fff; border: 0; cursor: pointer;">
                    {{ __('site.courses_page.enroll_now') }}
                </button>
            </form>
        @else
            {{-- Enrolling needs an account: sign in first, then come back to this course --}}
            <a href="{{ route('student.sign-in', ['course' => $course->slug]) }}" style="{{ $btn }} background: #D87C2E; color: #fff;">
                {{ __('site.courses_page.enroll_now') }}
            </a>
        @endif
        @break
    @case('soon')
        <span style="{{ $btn }} background: #EFEAE3; color: #8A7860;">
            {{ __('site.courses_page.opens_on', ['date' => $course->release_label]) }}
        </span>
        @break
    @default
        <a href="{{ route('courses.detail', $course->slug) }}" style="{{ $btn }} border: 1px solid #D87C2E; color: #C36720;">
            {{ __('site.courses_page.view_course') }}
        </a>
@endswitch
