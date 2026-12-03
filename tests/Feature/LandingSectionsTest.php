<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingSectionsTest extends TestCase
{
    use RefreshDatabase;

    /** Renders every copied landing page, so a broken section view cannot go live unnoticed. */
    public function test_every_copied_landing_page_renders(): void
    {
        $files = glob(database_path('seeders/data/source/landings/*.php'));
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $data = require $file;
            $slug = basename($file, '.php');
            Page::updateOrCreate(['slug' => "t-$slug"], [
                'key' => "t-$slug", 'title' => $slug, 'template' => 'landing', 'data' => ['sections' => $data['sections']],
            ]);

            $this->get("/t-$slug")->assertOk();
        }
    }

    public function test_old_addresses_redirect_and_dead_links_are_unwrapped(): void
    {
        $this->get('/self-drive-old')->assertRedirect(route('tours.show', 'self-drive'));
        $this->get('/meet-the-team')->assertRedirect(route('team'));
        $this->assertSame(
            '<p>Irish Gold and <a href="/faqs">FAQs</a></p>',
            \App\Support\DeadLinks::strip('<p><a href="/irish-gold/">Irish Gold</a> and <a href="/faqs">FAQs</a></p>'),
        );
    }
}
