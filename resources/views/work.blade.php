@php
    use App\Enums\ProjectCategory;

    $counts = $projects->countBy(fn ($project) => $project->category->value);
@endphp

<x-layouts.site title="Work" :description="'Everything '.config('site.name').' has built and shipped.'">
    <div class="wrap page" x-data="{ type: 'all' }">
        <header class="page-head">
            <p class="tag">{{ $projects->count() }} {{ Str::plural('project', $projects->count()) }}</p>
            <x-ui.title as="h1" size="xl" text="Work" />
        </header>

        @if ($projects->isNotEmpty())
            {{-- One chip per type that has projects; each carries its type's colour through data-category. --}}
            <div class="tabs" role="radiogroup" aria-label="Project type">
                <button type="button" role="radio" data-category="all" @click="type = 'all'" aria-checked="true" :aria-checked="type === 'all'">
                    All<sup>{{ $projects->count() }}</sup>
                </button>
                @foreach (ProjectCategory::cases() as $category)
                    @if ($counts->has($category->value))
                        <button type="button" role="radio" data-category="{{ $category->value }}" @click="type = '{{ $category->value }}'" aria-checked="false" :aria-checked="type === '{{ $category->value }}'">
                            {{ $category->getPluralLabel() }}<sup>{{ $counts[$category->value] }}</sup>
                        </button>
                    @endif
                @endforeach
            </div>

            <div class="board">
                @foreach ($projects as $project)
                    <x-project.pin :project="$project" :index="$loop->index" x-show="type === 'all' || type === '{{ $project->category->value }}'" />
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.site>
