<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_every_page_and_published_post(): void
    {
        $post = Post::factory()->create();
        $draft = Post::factory()->draft()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSeeInOrder([
                '<loc>'.url('/').'</loc>',
                '<loc>'.route('work').'</loc>',
                '<loc>'.route('about').'</loc>',
                '<loc>'.route('blog.index').'</loc>',
                '<loc>'.route('blog.show', $post->slug).'</loc>',
            ], false)
            ->assertDontSee(route('blog.show', $draft->slug), false);
    }
}
