@props(['status', 'message'])

{{-- No nav, no footer: nothing to read here but the way out. --}}
<x-layouts.site :title="(string) $status" nav="none" :footer="false">
    <section class="wrap flex min-h-screen flex-col items-center justify-center gap-4 text-center">
        <h1 class="title xl">{{ $status }}</h1>
        <p class="text-lg text-soft">{{ $message }}</p>
        <a href="{{ route('home') }}" class="arrow-link">Go home <span aria-hidden="true">→</span></a>
    </section>
</x-layouts.site>
