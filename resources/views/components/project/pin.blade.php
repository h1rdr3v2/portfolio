@props(['project', 'index' => 0])

@php
    $tilts = [-2.2, 1.6, -1, 2.4, -1.8, 1.1];
    $tints = ['#e9e2d2', '#dde6da', '#e6dcec', '#f3dccf', '#d9e3ee'];

    $images = $project->imageEntries();
    $cover = $images[0] ?? null;
    $isPortrait = fn (array $image): bool => $image['width'] && $image['height'] && $image['height'] > $image['width'];

    $meta = implode(' · ', array_filter([$project->category->getLabel(), $project->year]));
    $label = $project->is_featured ? $meta.' · Featured' : $meta;
    $style = sprintf('--r: %sdeg; --i: %d; --tint: %s', $tilts[$index % count($tilts)], min($index, 6), $tints[$index % count($tints)]);
    $classes = 'pinned card rise '.($cover ? 'polaroid' : 'note');
    $titleId = 'sheet-'.$project->slug;
@endphp

{{-- One project pinned to the board: a photo card when it has screenshots, a paper note when it has none.
     A featured project's card leads to its case on the homepage; any other opens its own sheet. --}}
<div {{ $attributes->class('board-item') }} data-category="{{ $project->category->value }}" @unless ($project->is_featured) x-data="{ seen: false }" @endunless>
    @if ($project->is_featured)
        <a href="{{ route('home') }}#{{ $project->slug }}" class="{{ $classes }}" style="{{ $style }}" x-reveal>
    @else
        <button type="button" @click="seen = true; $refs.sheet.showModal()" aria-haspopup="dialog" class="{{ $classes }}" style="{{ $style }}" x-reveal>
    @endif

    @if ($cover)
        <span @class(['frame', 'tall' => $isPortrait($cover)])>
            <img src="{{ $cover['url'] }}" alt="" width="{{ $cover['width'] }}" height="{{ $cover['height'] }}" loading="lazy" decoding="async">
        </span>
        <span class="name">{{ $project->name }}</span>
        <span class="tag">{{ $label }}</span>
    @else
        <span class="tag">{{ $label }}</span>
        <span class="name">{{ $project->name }}</span>
        <span class="about">{{ $project->summary() }}</span>
    @endif

    @if ($project->is_featured)
        </a>
    @else
        </button>

        {{-- A click lands on the dialog itself only in its padding or on the backdrop; the backdrop is the part outside its box. --}}
        <dialog x-ref="sheet" class="sheet" aria-labelledby="{{ $titleId }}" @click.self="($event.offsetX < 0 || $event.offsetY < 0) && $el.close()">
            {{-- Rendered on first open and kept, so the screenshots load only when asked for and the sheet still has its content while it slides shut. --}}
            <template x-if="seen">
                <div>
                    <form method="dialog"><button class="close" aria-label="Close">×</button></form>
                    <p class="tag">{{ $meta }}</p>
                    <h2 class="name" id="{{ $titleId }}">{{ $project->name }}</h2>

                    @if (count($images) > 0)
                        <div class="gallery">
                            @foreach ($images as $image)
                                <img src="{{ $image['url'] }}" alt="{{ $project->name }}, screenshot {{ $loop->iteration }}"
                                    width="{{ $image['width'] }}" height="{{ $image['height'] }}" loading="lazy" decoding="async"
                                    class="{{ $isPortrait($image) ? 'tall' : 'wide' }}">
                            @endforeach
                        </div>
                    @endif

                    @if ($project->description)
                        <p class="lede">{{ $project->description }}</p>
                    @endif

                    @if ($project->story)
                        <p>{{ $project->story }}</p>
                    @endif

                    <x-project.case-study :project="$project" />

                    <x-ui.tag-list :items="$project->tools ?? []" />

                    <x-project.links :project="$project" />
                </div>
            </template>
        </dialog>
    @endif
</div>
