{{-- One labelled input. Needs $name, $label; optional $type, $value, $autocomplete, $required, $help. --}}
@php $id = 'f-' . $name . '-' . ($formId ?? 'x'); @endphp
<div style="display: flex; flex-direction: column; gap: 6px;">
    <label for="{{ $id }}" style="font-size: 11px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #8A7860;">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type ?? 'text' }}" value="{{ $value ?? '' }}"
           @if($required ?? true) required @endif
           @if(!empty($autocomplete)) autocomplete="{{ $autocomplete }}" @endif
           style="width: 100%; padding: 12px 14px; border: 1px solid {{ $errors->has($name) ? '#B42318' : 'rgba(44,37,32,0.15)' }}; border-radius: 10px; background: #fff; font-size: 14px; color: #2C2520;">
    @if(!empty($help))
        <p style="font-size: 12px; color: #8A7860; margin: 0;">{{ $help }}</p>
    @endif
    @error($name)
        <p style="font-size: 12px; color: #B42318; margin: 0;">{{ $message }}</p>
    @enderror
</div>
