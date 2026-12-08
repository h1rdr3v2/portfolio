@props(['late' => false])

@php
    $site = config('site');
    [$firstName, $surname] = explode(' ', $site['name'], 2) + [1 => ''];
    /** Label => [route to link, route pattern that marks it current]. */
    $pages = [
        'Work' => ['work', 'work'],
        'Writing' => ['blog.index', 'blog.*'],
        'About' => ['about', 'about'],
    ];
@endphp

{{-- The bar of page links. On the homepage it is `late`: the market opens the page on its own,
     and the scene announces when it leaves or re-enters the screen so the bar can drop in or lift away. --}}
<nav aria-label="Site" @class(['top', 'late' => $late])
    @if ($late) x-data="{ shown: false }" x-on:scene-visibility.window="shown = ! $event.detail" :class="{ shown }" @endif>
    <div class="wrap tag flex h-[3.6rem] items-center justify-between gap-4 max-[520px]:gap-2.5">
        <a href="{{ route('home') }}">{{ $firstName }} <span class="max-[520px]:hidden">{{ $surname }}</span></a>

        <div class="links flex gap-[clamp(1rem,3.5vw,2.4rem)]">
            @foreach ($pages as $label => [$route, $pattern])
                <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>

        <a href="{{ $site['calendar_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Book a call" class="call"><span class="max-[520px]:hidden">Book a </span>call</a>
    </div>
</nav>
