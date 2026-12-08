<section aria-label="Reactions">
    <h2 class="text-xl font-semibold">Reactions</h2>
    <div class="mt-4 flex flex-wrap gap-2">
        @foreach ($reactions as $reaction)
            <button type="button" wire:click="toggle('{{ $reaction['emoji'] }}')" wire:loading.attr="disabled" wire:target="toggle"
                aria-pressed="{{ $reaction['mine'] ? 'true' : 'false' }}" aria-label="{{ $reaction['emoji'] }} {{ $reaction['count'] }}"
                @class([
                    'inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-full border-[1.5px] px-3 text-base transition-all active:scale-95 disabled:opacity-70',
                    'border-foreground bg-foreground text-background' => $reaction['mine'],
                    'border-border bg-card hover:border-foreground' => ! $reaction['mine'],
                ])>
                <span>{{ $reaction['emoji'] }}</span>
                @if ($reaction['count'] > 0)
                    <span @class(['text-xs tabular-nums', 'text-muted-foreground' => ! $reaction['mine']])>{{ $reaction['count'] }}</span>
                @endif
            </button>
        @endforeach
    </div>
</section>
