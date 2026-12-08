@props(['post', 'index' => 0])

@php
    $signals = [];
    foreach ($post->topReactions() as $reaction) {
        $signals[] = $reaction['emoji'].' '.$reaction['count'];
    }
    $comments = $post->comments_count ?? 0;
    if ($comments > 0) {
        $signals[] = $comments.' '.Str::plural('comment', $comments);
    }
@endphp

{{-- One post in the list. A whole-row link: a post is a page with a URL you can share. --}}
<a href="{{ route('blog.show', $post->slug) }}" x-reveal class="row rise" style="--i: {{ min($index, 6) }}">
    <span class="tag">
        <time datetime="{{ $post->published_at?->toIso8601String() }}">{{ $post->published_at?->format('M j, Y') }}</time>
        @if ($signals !== [])
            <span>{{ implode('  ', $signals) }}</span>
        @endif
    </span>
    <div>
        <h3>{{ $post->title }}</h3>
        @if ($post->excerpt)
            <p>{{ $post->excerpt }}</p>
        @endif
    </div>
    <span class="go" aria-hidden="true">↗</span>
</a>
