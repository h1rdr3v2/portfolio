@props(['project', 'light' => false])

@php($buttons = $project->linkButtons())

{{-- Where to get the project: stores first, source last. `light` is for a coloured ground. --}}
@if (count($buttons) > 0)
    <div {{ $attributes->class('stores') }}>
        @foreach ($buttons as $button)
            <x-ui.button-link :href="$button['url']" :icon="$button['icon']" :light="$light" target="_blank" rel="noopener noreferrer">{{ $button['label'] }}</x-ui.button-link>
        @endforeach
    </div>
@endif
