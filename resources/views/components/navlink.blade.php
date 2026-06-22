@props(['href', 'icon' => null])

{{-- @php
    $isActive = 'text-black hover:bg-gray-700 hover:text-white';

    if (request()->is('/') && $href === '/') {
        $isActive = 'bg-gray-900 text-white';
    } elseif (request()->is(trim($href, '/'))) {
        $isActive = 'bg-gray-900 text-white';
    }
@endphp



<a href="{{ $href }}" class="rounded-xl px-3 py-2 md:text-[14px] {{ $isActive }}">
    {{ $slot }}
</a> --}}

@php
    $isActive = (request()->is('/') && $href === '/') || request()->is(trim($href, '/'));
@endphp

<a href="{{ $href }}" class="nav-link {{ $isActive ? 'nav-link--active' : '' }}">
    @if ($icon)
        <i class="bx {{ $icon }}"></i>
    @endif
    {{ $slot }}
</a>

{{-- <a href="{{ $href }}" class="...">
    @if ($icon)
        <i class="bx {{ $icon }}"></i>
    @endif
    {{ $slot }}
</a> --}}
