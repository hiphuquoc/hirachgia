{{-- 
    Action Button Component - Unified Design
    
    @param string $url - Button URL (required for link) 
    @param string $text - Button text (required)
    @param string $icon - SVG path content (default: plus icon)
    @param string $type - Button type: 'link' | 'submit' | 'button' (default: 'link')
    @param string $variant - Color variant: 'primary' | 'success' | 'warning' | 'danger' | 'secondary' | 'outline' | 'outline-success' | 'outline-danger' | 'accent' | 'ghost' (default: 'primary')
    @param string $size - Size: 'sm' | 'md' | 'lg' (default: 'md')
    @param string $target - Link target attribute (optional, e.g., '_blank')
    @param string $class - Additional CSS classes (optional)
    @param bool $disabled - Whether button is disabled (default: false)
    @param string $id - Button ID (optional)
    @param string $onclick - Onclick handler (optional)
    @param bool $iconRight - Place icon on right side (default: false)
    @param string $iconAnimation - Icon animation type: 'rotate' | 'translate' | 'scale' | 'none' (default: 'rotate')
--}}

@php
    $icon = $icon ?? '<path d="M12 4.5v15m7.5-7.5h-15"/>';
    $hasIcon = !empty($icon) && trim($icon) !== '';
    $type = $type ?? 'link';
    $variant = $variant ?? 'primary';
    $size = $size ?? 'md';
    $disabled = $disabled ?? false;
    $class = $class ?? '';
    $iconRight = $iconRight ?? false;
    $iconAnimation = $iconAnimation ?? 'rotate';
    
    $btnClass = "actionBtn actionBtn--{$variant} actionBtn--{$size}";
    if ($iconRight) $btnClass .= ' actionBtn--iconRight';
    if ($iconAnimation !== 'rotate') $btnClass .= ' actionBtn--icon' . ucfirst($iconAnimation);
    if ($disabled) $btnClass .= ' actionBtn--disabled';
    if ($class) $btnClass .= ' ' . $class;
@endphp

@if($type === 'link')
    <a href="{{ $url ?? '#' }}" 
       class="{{ $btnClass }}" 
       @if(!empty($target)) target="{{ $target }}" @endif
       @if(!empty($id)) id="{{ $id }}" @endif
       @if(!empty($onclick)) onclick="{{ $onclick }}" @endif
       @if($disabled) aria-disabled="true" tabindex="-1" @endif>
        @if($hasIcon && !$iconRight)
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            {!! $icon !!}
        </svg>
        @endif
        <span>{{ $text }}</span>
        @if($hasIcon && $iconRight)
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            {!! $icon !!}
        </svg>
        @endif
    </a>
@else
    <button type="{{ $type }}" 
            class="{{ $btnClass }}" 
            @if(!empty($id)) id="{{ $id }}" @endif
            @if(!empty($onclick)) onclick="{{ $onclick }}" @endif
            @if($disabled) disabled @endif>
        @if($hasIcon && !$iconRight)
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            {!! $icon !!}
        </svg>
        @endif
        <span>{{ $text }}</span>
        @if($hasIcon && $iconRight)
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            {!! $icon !!}
        </svg>
        @endif
    </button>
@endif
