@php
    $site = config('site');
    /** What the profit pill reads before the first sale; the scene counts up from it. */
    $openingProfit = 34900;
    $noteTilts = [-1.6, 2];
@endphp

<x-layouts.site nav="late">
    <header class="wrap pt-[clamp(1rem,4vh,2.5rem)]">
        <div class="who">
            <img src="{{ $site['photo'] }}" alt="" width="40" height="40">
            <div>
                <h1>{{ $site['name'] }}</h1>
                <p>{{ $site['role'] }} · {{ $site['location'] }}</p>
            </div>
        </div>

        {{-- The nav stays away while the market is on screen and drops in once it has scrolled off. --}}
        <div class="scene" x-data="market({{ $openingProfit }})"
            x-intersect:enter="$dispatch('scene-visibility', true)" x-intersect:leave="$dispatch('scene-visibility', false)">
            <canvas x-ref="canvas" role="img" aria-label="A market in Umuahia seen from above: stalls under bright umbrellas, shoppers walking between them, chickens, and a keke passing on the road."></canvas>
            <div class="profit" aria-hidden="true">
                <span>Today's profit</span>
                <b x-text="profit">+₦{{ number_format($openingProfit) }}</b>
            </div>
            <p class="hand" aria-hidden="true">
                tap a stall
                <svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M38 4 C 34 22, 22 30, 8 34"/><path d="M17 26 L 7 34 L 19 39"/></svg>
            </p>
        </div>

        <p class="caption">
            Market day in Umuahia. Tap a stall to call a customer, tap the ground to add one. These are the people
            @if ($featured->contains('slug', 'mysales'))
                <a href="#mysales">MySales</a>
            @else
                MySales
            @endif
            is built for.
        </p>
    </header>

    <section class="block wrap intro">
        <p class="rise" x-reveal>
            Ndewo <span x-data="wavingHand" @mouseenter="wave()" @mousemove="wave()" role="img" aria-label="waving hand"><span class="waving-hand" :data-waving="waving">👋</span></span>
            I build iOS and Android apps for startups and businesses in <span class="country">{{ $site['country'] }}</span> and beyond, from the first sketch to the App Store and Play Store, backend included.
        </p>
        <p class="rise" x-reveal style="--i: 1">MyCGPA has been live since 2023 with 5,000+ students, and I've built an app for market traders and shipped one for the National Orientation Agency.</p>
        <x-site.book-call class="rise" x-reveal="" style="--i: 2">Tell me what you're building.</x-site.book-call>
    </section>

    @if ($featured->isNotEmpty())
        {{-- `data-prompt-after`: the name and email prompt waits until the visitor has reached the work. --}}
        <section id="projects" class="block wrap" data-prompt-after>
            <div class="head"><h2 class="tag">Featured</h2></div>

            @foreach ($featured as $project)
                <x-project.case :project="$project" :index="$loop->index" />
            @endforeach

            <div class="after-work rise" x-reveal>
                <a class="arrow-link" href="{{ route('work') }}">See all work <span aria-hidden="true">→</span></a>
                <x-site.book-call>Want an app like these?</x-site.book-call>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="block wrap" aria-label="What clients say">
            <div class="head"><h2 class="tag">What clients say</h2></div>

            <div class="notes">
                @foreach ($testimonials as $testimonial)
                    {{-- A short quote is written large, in the handwritten face; a long one stays in reading type. --}}
                    <figure x-reveal @class(['pinned note rise', 'big' => Str::length($testimonial->quote) < 90])
                        style="--r: {{ $noteTilts[$loop->index % count($noteTilts)] }}deg; --i: {{ $loop->index }}">
                        <blockquote>{{ $testimonial->quote }}</blockquote>
                        <figcaption>
                            @if ($testimonial->url)
                                <a href="{{ $testimonial->url }}" target="_blank" rel="noopener noreferrer">{{ $testimonial->author }}</a>
                            @else
                                <b>{{ $testimonial->author }}</b>
                            @endif
                            @if ($testimonial->author_title)
                                · {{ $testimonial->author_title }}
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>
