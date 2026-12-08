@props(['text', 'as' => 'h2', 'size' => null])

{{-- A display heading, word by word: each word sits in its own mask so the heading
     can rise into place as it scrolls into view. --}}
<{{ $as }} x-reveal {{ $attributes->class(['title', 'xl' => $size === 'xl']) }}>
    @foreach (preg_split('/\s+/', trim($text)) as $index => $word)
        <span class="wd"><span style="--i: {{ $index }}">{{ $word }}</span></span>
    @endforeach
</{{ $as }}>
