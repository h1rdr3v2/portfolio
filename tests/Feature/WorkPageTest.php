<?php

namespace Tests\Feature;

use App\Enums\ProjectCategory;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_pins_every_project_with_the_featured_ones_first(): void
    {
        Project::factory()->create(['slug' => 'later', 'name' => 'Later Thing', 'sort_order' => 2]);
        Project::factory()->create(['slug' => 'earlier', 'name' => 'Earlier Thing', 'sort_order' => 1]);
        Project::factory()->featured(2)->create(['slug' => 'second', 'name' => 'Second App']);
        Project::factory()->featured(1)->create(['slug' => 'first', 'name' => 'First App']);

        $this->get('/work')
            ->assertOk()
            ->assertViewIs('work')
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('slug')->all() === ['first', 'second', 'earlier', 'later'])
            ->assertSee('4 projects')
            ->assertSeeInOrder(['First App', 'Second App', 'Earlier Thing', 'Later Thing']);
    }

    public function test_a_featured_card_opens_its_own_sheet_instead_of_leaving_the_board(): void
    {
        Project::factory()->featured()->create(['slug' => 'mysales', 'year' => '2026', 'story' => 'Built for market traders.']);

        $this->get('/work')
            ->assertOk()
            ->assertSee('1 project')
            ->assertDontSee('1 projects')
            ->assertSee('2026 · Featured')
            ->assertSee('aria-labelledby="sheet-mysales"', false)
            ->assertSee('Built for market traders.')
            ->assertDontSee('#mysales"', false);
    }

    public function test_a_project_without_screenshots_is_a_note_with_its_summary(): void
    {
        Project::factory()->create(['images' => [], 'description' => null, 'story' => 'Built it in a week. Then kept going.']);
        Project::factory()->create(['images' => ['/images/projects/mysales/image-1.webp']]);

        $this->get('/work')
            ->assertOk()
            ->assertSee('<span class="about">Built it in a week.</span>', false)
            ->assertSee('pinned card rise note', false)
            ->assertSee('pinned card rise polaroid', false)
            ->assertSee('src="/images/projects/mysales/image-1.webp"', false);
    }

    public function test_the_filter_offers_only_the_types_in_use(): void
    {
        Project::factory()->count(2)->create(['category' => ProjectCategory::Mobile]);
        Project::factory()->create(['category' => ProjectCategory::Bot]);

        $response = $this->get('/work')->assertOk();

        $response
            ->assertSeeInOrder(['All<sup>3</sup>', 'Mobile apps<sup>2</sup>', 'Chatbots<sup>1</sup>'], false)
            ->assertDontSee('data-category="website"', false)
            ->assertDontSee('data-category="api"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'aria-checked="true"'));
    }

    public function test_a_project_opens_a_sheet_with_its_whole_story(): void
    {
        Project::factory()->withCaseStudy()->create([
            'slug' => 'faucet-bot',
            'name' => 'Faucet Bot',
            'category' => ProjectCategory::Bot,
            'year' => '2025',
            'description' => 'A bot that pays out.',
            'story' => 'It grew to twelve bots.',
            'tools' => ['Telegraf', 'Redis'],
            'links' => ['telegram' => 'https://t.me/faucet_bot'],
            'images' => ['/images/projects/mysales/image-1.webp', '/images/projects/mysales/image-2.webp'],
        ]);

        $this->get('/work')
            ->assertOk()
            ->assertSeeInOrder([
                '<dialog',
                'aria-labelledby="sheet-faucet-bot"',
                'Chatbot · 2025',
                'id="sheet-faucet-bot"',
                'Faucet Bot, screenshot 2',
                'A bot that pays out.',
                'It grew to twelve bots.',
                'live in production',
                'Telegraf',
                'Redis',
                'https://t.me/faucet_bot',
            ], false);
    }

    public function test_it_copes_with_an_empty_database(): void
    {
        $this->get('/work')
            ->assertOk()
            ->assertSee('0 projects')
            ->assertDontSee('role="radiogroup"', false);
    }
}
