<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use App\Models\Role;
use App\Models\Snippet;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_opens_on_the_market_with_the_featured_cases_in_order(): void
    {
        Project::factory()->featured(2)->create(['slug' => 'second', 'name' => 'Second App']);
        Project::factory()->featured(1)->create(['slug' => 'first', 'name' => 'First App']);

        $this->get('/')
            ->assertOk()
            ->assertViewIs('home')
            ->assertViewHas('featured', fn ($featured) => $featured->pluck('slug')->all() === ['first', 'second'])
            ->assertSee('x-data="market(34900)"', false)
            ->assertSee('+₦34,900')
            ->assertSee(config('site.name'))
            ->assertSeeInOrder(['Featured', 'id="first"', 'First App', 'id="second"', 'Second App', 'See all work'], false)
            ->assertSee(route('work'));
    }

    public function test_it_lists_only_what_belongs_on_the_homepage(): void
    {
        Project::factory()->featured()->create();
        Project::factory()->create(['name' => 'Board Only Project']);
        Post::factory()->create(['title' => 'A Post For The Blog']);
        Role::factory()->current()->create(['company' => 'Bleon CO LTD']);
        Snippet::factory()->create(['key' => 'now', 'body' => 'Building **things**.']);

        $this->get('/')
            ->assertOk()
            ->assertViewMissing('projects')
            ->assertViewMissing('posts')
            ->assertDontSee('Board Only Project')
            ->assertDontSee('A Post For The Blog')
            ->assertDontSee('Bleon CO LTD')
            ->assertDontSee('Building <strong>things</strong>.', false);
    }

    public function test_published_testimonials_are_shown_in_order(): void
    {
        Testimonial::factory()->create(['author' => 'Second Client', 'sort_order' => 2]);
        Testimonial::factory()->create(['author' => 'First Client', 'author_title' => 'Founder, HafrikPlay', 'url' => 'https://hafrik.com', 'sort_order' => 1]);
        Testimonial::factory()->unpublished()->create(['author' => 'Hidden Client']);

        $this->get('/')
            ->assertOk()
            ->assertSee('What clients say')
            ->assertSee('href="https://hafrik.com"', false)
            ->assertSeeInOrder(['First Client', 'Founder, HafrikPlay', 'Second Client'])
            ->assertDontSee('Hidden Client');
    }

    public function test_a_featured_project_shows_its_case_study(): void
    {
        Project::factory()->featured()->withCaseStudy()->create([
            'problem' => 'Traders kept their books on paper.',
            'outcome' => 'Profit tracked daily, offline.',
            'metrics' => [['value' => '3 yrs', 'label' => 'live in production']],
        ]);
        Project::factory()->featured(2)->create(['name' => 'Story Only']);

        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSeeInOrder(['live in production', '3 yrs', 'The problem', 'Traders kept their books on paper.', 'The result', 'Profit tracked daily, offline.'])
            ->assertSee('Want an app like these?');

        $this->assertSame(1, substr_count($response->getContent(), 'The problem'));
    }

    public function test_a_project_without_a_story_or_screens_still_renders(): void
    {
        Project::factory()->featured()->create([
            'name' => 'Bare Card',
            'description' => null,
            'story' => null,
            'images' => [],
            'tools' => [],
            'links' => [],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Bare Card')
            ->assertDontSee('Bare Card, screenshot');
    }

    public function test_the_caption_links_to_mysales_only_when_it_is_featured(): void
    {
        Project::factory()->featured()->create(['slug' => 'another-app']);

        $this->get('/')
            ->assertOk()
            ->assertSee('MySales')
            ->assertDontSee('href="#mysales"', false);

        Project::factory()->featured(2)->create(['slug' => 'mysales', 'name' => 'MySales']);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="#mysales"', false)
            ->assertSee('id="mysales"', false);
    }

    public function test_the_social_preview_tags_are_in_the_html(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee(config('site.name'));
    }

    public function test_it_copes_with_an_empty_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewHas('featured', fn ($featured) => $featured->isEmpty())
            ->assertViewHas('testimonials', fn ($testimonials) => $testimonials->isEmpty())
            ->assertDontSee('Featured')
            ->assertDontSee('What clients say')
            ->assertSee(config('site.calendar_url'));
    }
}
