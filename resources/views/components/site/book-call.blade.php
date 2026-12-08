{{-- The one thing a visitor should do next: a line of lead-in when there is one, then the booking link. --}}
<div {{ $attributes->class('cta') }}>
    @if ($slot->isNotEmpty())
        <span>{{ $slot }}</span>
    @endif
    <x-ui.button-link :href="config('site.calendar_url')" target="_blank" rel="noopener noreferrer">Book a call <span aria-hidden="true">→</span></x-ui.button-link>
</div>
