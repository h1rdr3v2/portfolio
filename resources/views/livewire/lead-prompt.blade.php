{{-- Slides in once the visitor has seen some work. Whether it is open, small or dismissed is the browser's business (Alpine); the server only takes the details and sends the email. --}}
<aside class="reach" aria-label="Leave your details"
    x-data="leadPrompt" :class="{ open, mini }"
    @scroll.window.passive="offer()"
    x-on:lead-sent.window="setTimeout(() => dismiss(), 3200)">
    <button type="button" class="close" aria-label="Close" @click="dismiss()">×</button>
    <button type="button" class="peek hand" @click="mini = false">{{ $sent ? 'Thank you!' : 'Building something?' }}</button>

    <div class="reach-body">
        @if ($sent)
            <p>Got it, {{ $firstName }}. I'll be in touch soon.</p>
        @else
            <p>Leave your details and I'll reach out.</p>
            <form wire:submit="send">
                <input type="text" wire:model="name" placeholder="Your name" aria-label="Your name" autocomplete="name" maxlength="60" required>
                @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror

                <input type="email" wire:model="email" placeholder="Email" aria-label="Email" autocomplete="email" maxlength="120" required>
                @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror

                {{-- Honeypot: hidden from people, filled in by bots, rejected by the server. --}}
                <input type="text" wire:model="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
                @error('website') <span class="text-xs text-red-600">{{ $message }}</span> @enderror

                <button type="submit" class="btn" wire:loading.attr="disabled" wire:target="send">
                    <span wire:loading.remove wire:target="send">Reach me →</span>
                    <span wire:loading wire:target="send">Sending…</span>
                </button>
            </form>
        @endif
    </div>
</aside>
