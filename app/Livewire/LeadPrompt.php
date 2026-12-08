<?php

namespace App\Livewire;

use App\Mail\LeadReceived;
use App\Services\ReaderFingerprint;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Throwable;

/** The small card that asks a visitor for a name and an email, and mails them to the site's owner. */
class LeadPrompt extends Component
{
    #[Validate('required|string|min:2|max:60', onUpdate: false)]
    public string $name = '';

    #[Validate('required|email|max:120', onUpdate: false)]
    public string $email = '';

    /** A field no person sees; bots fill everything in. */
    #[Validate('max:0', onUpdate: false, message: 'Something went wrong. Please try again.')]
    public string $website = '';

    /** The path the visitor was on, kept from the first render because later requests come from Livewire's own endpoint. */
    #[Locked]
    public string $page = '';

    public bool $sent = false;

    public function mount(): void
    {
        $this->page = request()->path();
    }

    public function send(ReaderFingerprint $fingerprint): void
    {
        $this->validate();

        $reader = $fingerprint->for(request());

        if (RateLimiter::tooManyAttempts('leads:'.$reader, 3)) {
            $this->addError('email', 'Too many tries in a short time. Give it a few minutes.');

            return;
        }
        RateLimiter::hit('leads:'.$reader, 600);

        try {
            Mail::to(config('site.email'))->send(new LeadReceived(trim($this->name), $this->email, $this->page));
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('email', "That didn't send. Email me at ".config('site.email').'.');

            return;
        }

        $this->sent = true;
        $this->dispatch('lead-sent');
    }

    public function render(): View
    {
        return view('livewire.lead-prompt', [
            'firstName' => Str::of($this->name)->trim()->before(' ')->toString(),
        ]);
    }
}
