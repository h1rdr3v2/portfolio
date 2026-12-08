@props(['role'])

@php
    $bookingLink = '<a href="'.e(config('site.calendar_url')).'" target="_blank" rel="noopener noreferrer">$1</a>';
@endphp

{{-- One role on the experience list: when and as what on the left, where and what it was on the right. --}}
<article class="row rise" x-reveal>
    <span class="tag">
        {{ $role->period }}
        @if ($role->title)
            <span>{{ $role->title }}</span>
        @endif
    </span>
    <div>
        <h3>{{ $role->company }}</h3>
        @foreach ($role->description ?? [] as $line)
            {{-- "schedule a meeting" inside a role's copy becomes the booking link; the line is escaped before the link goes in. --}}
            <p>{!! preg_replace('/(schedule a meeting)/i', $bookingLink, e($line)) !!}</p>
        @endforeach
    </div>
</article>
