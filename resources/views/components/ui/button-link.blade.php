@props(['icon' => null, 'light' => false])

{{-- A pill button that is really a link, since every use goes somewhere. `light` is for a coloured ground. --}}
<a {{ $attributes->class(['btn', 'light' => $light]) }}>
    @if ($icon)
        <x-ui.icon :name="$icon" class="size-4" />
    @endif
    {{ $slot }}
</a>
