@props(['project'])

{{-- The client's side of a project: the numbers, what was in the way, what changed. Nothing when none of it is filled in.
     It sits on a coloured case card and on the paper project sheet, so it takes its colours from whatever holds it. --}}
@if ($project->hasCaseStudy())
    <div {{ $attributes->class('grid gap-[clamp(1.5rem,4vw,2.5rem)]') }}>
        @if (filled($project->metrics))
            <dl class="stats">
                @foreach ($project->metrics as $metric)
                    {{-- The label comes first for a valid list; the number is shown above it. --}}
                    <div class="flex flex-col-reverse">
                        <dt>{{ $metric['label'] }}</dt>
                        <dd x-count>{{ $metric['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif

        @if (filled($project->problem) || filled($project->outcome))
            <dl class="pair">
                @if (filled($project->problem))
                    <div>
                        <dt class="tag">The problem</dt>
                        <dd>{{ $project->problem }}</dd>
                    </div>
                @endif
                @if (filled($project->outcome))
                    <div>
                        <dt class="tag">The result</dt>
                        <dd>{{ $project->outcome }}</dd>
                    </div>
                @endif
            </dl>
        @endif
    </div>
@endif
