@php($site = config('site'))

<x-layouts.site title="About">
    <div class="wrap page">
        <header class="page-head">
            <p class="tag">{{ $site['role'] }}</p>
            <x-ui.title as="h1" size="xl" text="About" />
        </header>

        <section class="about">
            <figure class="pinned polaroid rise" style="--r: -3deg" x-reveal>
                <img src="{{ $site['photo'] }}" alt="{{ $site['name'] }}" width="256" height="256">
                <figcaption class="hand">{{ $site['location'] }}</figcaption>
            </figure>

            <div class="bio">
                @if ($now)
                    {{-- Rendered by the site's own markdown pipeline from the `now` snippet; never reader input. --}}
                    <div class="rise" x-reveal>{!! $now !!}</div>
                @endif
                <div class="tag rise" style="--i: 1" x-reveal>
                    <x-site.socials />
                </div>
            </div>
        </section>

        @if ($roles->isNotEmpty())
            <section id="experience">
                <x-ui.title text="Experience" />
                <div class="rows mt-6">
                    @foreach ($roles as $role)
                        <x-site.role-row :role="$role" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.site>
