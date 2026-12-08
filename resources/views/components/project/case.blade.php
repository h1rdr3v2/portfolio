@props(['project', 'index' => 0])

@php
    $palettes = ['case-navy', 'case-green', 'case-plum'];
    $tilts = [-5, 0, 5];
    $drifts = [50, 120, 50];

    $images = $project->imageEntries();
    $first = $images[0] ?? null;
    $portrait = $first && $first['width'] && $first['height'] && $first['height'] > $first['width'];
    // Only the first card can be on screen when the page opens.
    $loading = $index === 0 ? 'eager' : 'lazy';
    // Every other card puts its screens on the left, once there is room for two columns.
    $screensFirst = $index % 2 === 1;
@endphp

{{-- A featured project as a full-width coloured card: what it is, its screens, the numbers, where to get it. --}}
<article id="{{ $project->slug }}" x-reveal {{ $attributes->class(['case rise', $palettes[$index % count($palettes)]]) }}>
    <div @class(['@container', 'col-span-full' => ! $first])>
        @if ($project->year)
            <p class="tag">{{ $project->year }}</p>
        @endif
        <h3 style="--chars: {{ Str::length($project->name) }}">{{ $project->name }}</h3>
        @if ($project->description)
            <p class="lede">{{ $project->description }}</p>
        @endif
        @if ($project->story)
            <p class="story">{{ $project->story }}</p>
        @endif
    </div>

    @if ($portrait)
        {{-- Phone screens stand three abreast, tilted, and drift as the card crosses the screen. --}}
        <div @class(['shots', 'md:order-first' => $screensFirst])>
            @foreach (array_slice($images, 0, 3) as $position => $image)
                <img src="{{ $image['url'] }}" alt="{{ $project->name }}, screenshot {{ $position + 1 }}"
                    width="{{ $image['width'] }}" height="{{ $image['height'] }}"
                    loading="{{ $loading }}" decoding="async"
                    style="--r: {{ $tilts[$position] }}deg; --k: {{ $drifts[$position] }}">
            @endforeach
        </div>
    @elseif ($first)
        <div @class(['md:order-first' => $screensFirst])>
            <img src="{{ $first['url'] }}" alt="{{ $project->name }}, screenshot 1"
                width="{{ $first['width'] }}" height="{{ $first['height'] }}"
                loading="{{ $loading }}" decoding="async"
                class="w-full rounded-[clamp(8px,1.2vw,18px)] shadow-[0_26px_50px_-18px_rgb(0_0_0/0.55)]">
        </div>
    @endif

    <div class="case-foot">
        <x-project.case-study :project="$project" />

        <div class="ends">
            <x-ui.tag-list :items="$project->tools ?? []" />
            <x-project.links :project="$project" light />
        </div>
    </div>
</article>
