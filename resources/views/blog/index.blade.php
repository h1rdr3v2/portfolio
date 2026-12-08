<x-layouts.site title="Writing" :description="'Notes and posts by '.config('site.name').'.'">
    <div class="wrap page">
        <header class="page-head">
            <p class="tag">{{ $posts->count() }} {{ Str::plural('post', $posts->count()) }}</p>
            <x-ui.title as="h1" size="xl" text="Writing" />
        </header>

        @if ($posts->isEmpty())
            <p class="text-soft">Nothing published yet. The first post is on its way.</p>
        @else
            <div class="rows">
                @foreach ($posts as $post)
                    <x-blog.post-row :post="$post" :index="$loop->index" />
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.site>
