@props(['name'])

@php
    $paths = [
        'compass' => '<circle cx="12" cy="12" r="9"/><path d="M14.5 9.5 13 13l-3.5 1.5L11 11l3.5-1.5Z"/>',
        'wheel' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="2"/><path d="M12 4v3M12 17v3M4.9 7.5l2.6 1.5M16.5 15l2.6 1.5M4.9 16.5l2.6-1.5M16.5 9l2.6-1.5"/>',
        'sail' => '<path d="M12 3v14"/><path d="M12 4 6 14h6Z"/><path d="M12 7l4.5 7H12Z"/><path d="M4 18h16l-2 3H6l-2-3Z"/>',
        'wave' => '<path d="M3 15c1.5-2 3.5-2 5 0s3.5 2 5 0 3.5-2 5 0 3.5 2 5 0"/><path d="M3 10c1.5-2 3.5-2 5 0s3.5 2 5 0 3.5-2 5 0 3.5 2 5 0"/>',
        'anchor' => '<circle cx="12" cy="5" r="2"/><path d="M12 7v14M8 12H4a8 8 0 0 0 8 9 8 8 0 0 0 8-9h-4"/>',
        'boat' => '<path d="M4 15h16l-2 5H6l-2-5Z"/><path d="M12 15V4M12 4l5 4H12"/><path d="M8 8l4-4"/>',
        'buoy' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="m6.3 6.3 3 3M18 18l-3-3M6.3 17.7l3-3M18 6l-3 3"/>',
    ];
@endphp

<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" {{ $attributes }}>
    {!! $paths[$name] ?? '' !!}
</svg>
