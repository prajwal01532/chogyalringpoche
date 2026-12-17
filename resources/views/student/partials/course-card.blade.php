{{-- One owned course on the dashboard: picture, category, progress, access left, continue + PDF. Needs $purchase, $p (progress), $date. --}}
@php $c = $purchase->course; $complete = $p['total'] > 0 && $p['done'] === $p['total']; @endphp
<article class="db-course">
    <a href="{{ route('courses.detail', $c->slug) }}" class="db-course-img">
        @if($c->image_url)
            <img src="{{ $c->image_url }}" alt="" loading="lazy">
        @endif
        <span class="db-chip">{{ $c->category }}</span>
        @if($complete)
            <span class="db-done-badge" title="{{ __('site.account.course_complete') }}">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12" /></svg>
            </span>
        @endif
    </a>
    <div class="db-course-body">
        <h3><a href="{{ route('courses.detail', $c->slug) }}">{{ $c->title }}</a></h3>
        <p class="db-course-meta">
            {{ trans_choice('site.courses_page.lessons_count', $p['total'], ['count' => $p['total']]) }}@if($c->level) · {{ $c->level_label }}@endif
        </p>

        <div class="db-bar" role="progressbar" aria-valuenow="{{ $p['percent'] }}" aria-valuemin="0" aria-valuemax="100">
            <span style="width: {{ $p['percent'] }}%;"></span>
        </div>
        <div class="db-course-progress">
            <span>{{ __('site.account.lessons_done', ['done' => $p['done'], 'total' => $p['total']]) }}</span>
            <strong>{{ $p['percent'] }}%</strong>
        </div>
        <p class="db-course-sub">
            @if($complete)
                {{ __('site.account.course_complete') }}
            @elseif($p['time_left'])
                {{ __('site.account.time_left', ['time' => $p['time_left']]) }}
            @endif
        </p>
        <p class="db-course-access {{ $purchase->days_left !== null && $purchase->days_left <= 7 ? 'is-warn' : '' }}">
            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
            @if($purchase->expires_at === null)
                {{ __('site.account.access_lifetime') }}
            @else
                {{ trans_choice('site.account.access_days_left', $purchase->days_left, ['days' => $purchase->days_left]) }}
                ({{ __('site.account.access_until', ['date' => $date($purchase->expires_at)]) }})
            @endif
        </p>
    </div>
    <div class="db-course-actions">
        <a href="{{ route('courses.detail', $c->slug) }}#lessons" class="db-btn db-btn-primary">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4" /></svg>
            {{ $p['done'] > 0 ? __('site.account.continue') : __('site.courses_page.start_watching') }}
        </a>
        @if($c->hasWorkbook())
            <a href="{{ route('courses.workbook', $c->slug) }}" class="db-btn db-btn-ghost" title="{{ __('site.account.workbook_short') }}">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 3v12" /><polyline points="7 10 12 15 17 10" /><path d="M5 21h14" /></svg>
                <span>PDF</span>
            </a>
        @endif
    </div>
</article>
