<x-layouts.site :title="$post->title" :description="$post->excerpt ?: null" :image="$post->coverImageUrl()" type="article" :published-at="$post->published_at?->toIso8601String()">
    {{-- The hairline at the top showing how far through the post you are. --}}
    <div x-data="readingProgress" aria-hidden="true" class="fixed inset-x-0 top-0 z-[60] h-0.5 origin-left bg-accent" :style="`transform: scaleX(${progress / 100})`"></div>

    <div class="wrap page">
        {{-- Long-form reads best in a narrower column than the rest of the site. --}}
        <div class="mx-auto max-w-[46rem]">
            <article>
                <a href="{{ route('blog.index') }}" class="tag transition-colors hover:text-foreground">← All posts</a>

                <header class="mt-8 grid gap-5">
                    <p class="tag flex flex-wrap items-center gap-x-3 gap-y-1">
                        <time datetime="{{ $post->published_at?->toIso8601String() }}">{{ $post->published_at?->format('M j, Y') }}</time>
                        <span aria-hidden="true">·</span>
                        <span>{{ $post->reading_minutes }} min read</span>
                        <span aria-hidden="true">·</span>
                        <span class="inline-flex items-center gap-1"><x-ui.icon name="eye" class="size-3.5" /> {{ $post->views }} {{ Str::plural('view', $post->views) }}</span>
                    </p>
                    <x-ui.title as="h1" :text="$post->title" class="text-[clamp(1.9rem,4.4vw,3.2rem)]" />
                    @if ($post->excerpt)
                        <p class="text-[clamp(1.1rem,1.7vw,1.3rem)] leading-snug text-soft">{{ $post->excerpt }}</p>
                    @endif
                    <x-ui.tag-list :items="$post->tags ?? []" />
                </header>

                @if ($post->coverImageUrl())
                    <img src="{{ $post->coverImageUrl() }}" alt="" class="mt-8 w-full rounded-xl border border-border object-cover">
                @endif

                {{-- The HTML the server produced from the author's markdown, raw HTML disallowed. --}}
                <div class="prose prose-post mt-10 w-full max-w-none prose-headings:font-bold prose-headings:tracking-tight">{!! $post->body_html !!}</div>
            </article>

            <div class="mt-14 border-t border-border pt-10">
                <livewire:post-reactions :post="$post" />
            </div>

            <div class="mt-10 border-t border-border pt-10">
                <livewire:post-comments :post="$post" />
            </div>

            @if ($previous || $next)
                <nav aria-label="More posts" class="mt-10 grid gap-4 border-t border-border pt-10 sm:grid-cols-2">
                    @if ($previous)
                        <a href="{{ route('blog.show', $previous->slug) }}" class="rounded-xl bg-card p-5 transition-transform duration-300 ease-out hover:-translate-y-1">
                            <span class="tag">← Previous</span>
                            <span class="mt-2 block font-medium">{{ $previous->title }}</span>
                        </a>
                    @endif
                    @if ($next)
                        <a href="{{ route('blog.show', $next->slug) }}" class="rounded-xl bg-card p-5 text-right transition-transform duration-300 ease-out hover:-translate-y-1 sm:col-start-2">
                            <span class="tag">Next →</span>
                            <span class="mt-2 block font-medium">{{ $next->title }}</span>
                        </a>
                    @endif
                </nav>
            @endif
        </div>
    </div>
</x-layouts.site>
