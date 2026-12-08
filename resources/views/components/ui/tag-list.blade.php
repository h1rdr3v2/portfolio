@props(['items' => []])

@if (count($items) > 0)
    <ul {{ $attributes->class('chips') }}>
        @foreach ($items as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
@endif
