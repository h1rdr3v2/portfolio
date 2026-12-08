<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Snippet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_bio_comes_from_the_now_snippet(): void
    {
        Snippet::factory()->create(['key' => 'now', 'body' => 'Building **things**.']);

        $this->get('/about')
            ->assertOk()
            ->assertViewIs('about')
            ->assertSee('Building <strong>things</strong>.', false)
            ->assertSee(config('site.role'))
            ->assertSee(config('site.location'))
            ->assertSee('src="'.config('site.photo').'"', false);
    }

    public function test_roles_are_listed_in_order_with_the_booking_link(): void
    {
        Role::factory()->create(['company' => 'Older Co', 'title' => 'Lead Developer', 'period' => '2017 to 2021', 'sort_order' => 2]);
        Role::factory()->current()->create(['company' => 'Bleon CO LTD', 'title' => 'Founder', 'sort_order' => 1]);

        $this->get('/about')
            ->assertOk()
            ->assertViewHas('roles', fn ($roles) => $roles->pluck('company')->all() === ['Bleon CO LTD', 'Older Co'])
            ->assertSeeInOrder(['id="experience"', 'Founder', 'Bleon CO LTD', '2017 to 2021', 'Lead Developer', 'Older Co'], false)
            ->assertSee('<a href="'.config('site.calendar_url').'" target="_blank" rel="noopener noreferrer">schedule a meeting</a>', false);
    }

    public function test_it_copes_with_an_empty_database(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertViewHas('now', null)
            ->assertViewHas('roles', fn ($roles) => $roles->isEmpty())
            ->assertSee(config('site.location'))
            ->assertDontSee('id="experience"', false);
    }
}
