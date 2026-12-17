{{-- A user's profile picture in a circle, or the first letter of their name. Needs $student and $size (px). --}}
@if($student->avatar_url)
    <img src="{{ $student->avatar_url }}" alt="" width="{{ $size }}" height="{{ $size }}"
         style="width: {{ $size }}px; height: {{ $size }}px; border-radius: 9999px; object-fit: cover; flex: none; display: block; {{ $extra ?? '' }}">
@else
    <span aria-hidden="true"
          style="width: {{ $size }}px; height: {{ $size }}px; border-radius: 9999px; flex: none; display: inline-flex; align-items: center; justify-content: center; background: #EFE4D6; color: #C36720; font-family: 'Inter', sans-serif; font-weight: 700; font-size: {{ round($size * 0.42) }}px; {{ $extra ?? '' }}">{{ $student->initial }}</span>
@endif
