<?php

namespace Tests\Feature;

use App\Livewire\LeadPrompt;
use App\Mail\LeadReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class LeadPromptTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_s_details_are_emailed_to_the_owner(): void
    {
        Mail::fake();

        $prompt = Livewire::test(LeadPrompt::class)
            ->set('name', '  Grace Okafor ')
            ->set('email', 'grace@example.com')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertDispatched('lead-sent')
            ->assertSee('Thank you!')
            ->assertSee("Got it, Grace. I'll be in touch soon.", false);

        Mail::assertSent(LeadReceived::class, function (LeadReceived $mail) use ($prompt): bool {
            return $mail->hasTo(config('site.email'))
                && $mail->hasReplyTo('grace@example.com', 'Grace Okafor')
                && $mail->hasSubject('New lead: Grace Okafor')
                && $mail->page === $prompt->get('page');
        });
        Mail::assertSentCount(1);
    }

    public function test_the_email_carries_the_details_and_the_page(): void
    {
        $mail = new LeadReceived('Grace Okafor', 'grace@example.com', 'work');

        $mail->assertSeeInOrderInHtml(['Grace Okafor', 'grace@example.com', url('work')]);
    }

    public function test_a_name_and_a_real_email_are_required(): void
    {
        Mail::fake();

        Livewire::test(LeadPrompt::class)
            ->call('send')
            ->assertHasErrors(['name', 'email']);

        Livewire::test(LeadPrompt::class)
            ->set('name', 'G')
            ->set('email', 'not-an-email')
            ->call('send')
            ->assertHasErrors(['name', 'email'])
            ->assertSet('sent', false);

        Mail::assertNothingSent();
    }

    public function test_the_honeypot_rejects_bots(): void
    {
        Mail::fake();

        Livewire::test(LeadPrompt::class)
            ->set('name', 'Bot')
            ->set('email', 'bot@example.com')
            ->set('website', 'http://spam')
            ->call('send')
            ->assertHasErrors('website')
            ->assertSet('sent', false);

        Mail::assertNothingSent();
    }

    public function test_the_fourth_try_in_a_short_time_is_refused(): void
    {
        Mail::fake();

        $send = fn () => Livewire::test(LeadPrompt::class)
            ->set('name', 'Grace')
            ->set('email', 'grace@example.com')
            ->call('send');

        $send()->assertSet('sent', true);
        $send()->assertSet('sent', true);
        $send()->assertSet('sent', true);
        $send()->assertHasErrors('email')->assertSet('sent', false);

        Mail::assertSentCount(3);
    }

    public function test_a_failed_send_says_so_and_offers_the_address(): void
    {
        Exceptions::fake();
        Mail::shouldReceive('to->send')->once()->andThrow(new RuntimeException('SMTP is down'));

        Livewire::test(LeadPrompt::class)
            ->set('name', 'Grace')
            ->set('email', 'grace@example.com')
            ->call('send')
            ->assertHasErrors('email')
            ->assertSee(config('site.email'))
            ->assertSet('sent', false)
            ->assertNotDispatched('lead-sent');

        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_the_prompt_is_on_the_homepage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire(LeadPrompt::class);
    }
}
