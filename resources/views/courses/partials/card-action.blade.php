{{--
    The single button on a catalogue card. Needs $course and $state:
    owned → continue watching · view → course page (Enroll Now is only on the course page)
--}}
@php
    $btn = 'display: inline-flex; align-items: center; justify-content: center; gap: 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 11px 18px; border-radius: 10px; white-space: nowrap;';
@endphp
@if($state === 'owned')
    <a href="{{ route('courses.detail', $course->slug) }}" style="{{ $btn }} background: #2C2520; color: #fff;">
        {{ __('site.courses_page.continue_course') }}
    </a>
@else
    <a href="{{ route('courses.detail', $course->slug) }}" style="{{ $btn }} background: #D87C2E; color: #fff;">
        {{ __('site.courses_page.view_course') }}
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><polyline points="13 6 19 12 13 18" /></svg>
    </a>
@endif
