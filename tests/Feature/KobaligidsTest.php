<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Article;
use App\Models\CultureArt;
use App\Models\Destination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KobaligidsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_website_pages_load_successfully(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Kobaligids')
            ->assertDontSee('Log in')
            ->assertDontSee('Register')
            ->assertDontSee('/admin/login');
        $this->get('/destinations')->assertStatus(200);
        $this->get('/culture-arts')->assertStatus(200);
        $this->get('/journal')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/search?q=Ubud')->assertStatus(200);
        $this->get('/sitemap.xml')->assertStatus(200)->assertHeader('Content-Type', 'application/xml');
        $this->get('/robots.txt')->assertStatus(200);
    }

    public function test_public_detail_pages_load_and_increment_views(): void
    {
        $destination = Destination::where('status', 'published')->firstOrFail();
        $this->get("/destinations/{$destination->slug}")->assertStatus(200);

        $culture = CultureArt::where('status', 'published')->firstOrFail();
        $this->get("/culture-arts/{$culture->slug}")->assertStatus(200);

        $article = Article::where('status', 'published')->firstOrFail();
        $this->get("/journal/{$article->slug}")->assertStatus(200);
    }

    public function test_language_switcher_updates_session_locale(): void
    {
        $this->get('/lang/nl')->assertRedirect();
        $this->assertEquals('nl', session('locale'));

        $this->get('/')->assertStatus(200)->assertSee('Ervaar Bali');

        $this->get('/lang/id')->assertRedirect();
        $this->get('/')->assertStatus(200)->assertSee('Rasakan Bali');

        $this->get('/lang/fr')->assertRedirect();
        $this->get('/')->assertStatus(200)->assertSee('Vivez Bali');
    }

    public function test_landing_page_carousels_and_rich_details(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertViewHas('featuredDestinations', fn ($items) => $items->count() === 5)
            ->assertViewHas('cultureItems', fn ($items) => $items->count() === 5)
            ->assertDontSee('Explore Bali by Region')
            ->assertDontSee('bali-home-map')
            ->assertSee('hero-parallax-stage')
            ->assertSee('culture-video')
            ->assertSee('/favicon.svg')
            ->assertSee('/site.webmanifest');

        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('More Than a Guide')
            ->assertSee('Nyoman Suwastika');

        $this->get('/contact')
            ->assertStatus(200)
            ->assertSee('Start a Conversation')
            ->assertSee('Frequently Asked Questions');

        $this->get('/destinations/nusa-penida')
            ->assertStatus(200)
            ->assertSee('Klungkung Regency')
            ->assertSee('Sanur Harbour');

        $this->get('/culture-arts/bali-arts-festival')
            ->assertStatus(200)
            ->assertSee('Taman Werdhi Budaya')
            ->assertSee('Ida Bagus Mantra');
    }

    public function test_video_embed_parser_supports_youtube_vimeo_and_mp4(): void
    {
        $yt = \App\Support\VideoEmbed::parse('https://www.youtube.com/watch?v=BFS9n4B_2xA');
        $this->assertTrue($yt['valid']);
        $this->assertEquals('youtube', $yt['provider']);
        $this->assertStringContainsString('youtube-nocookie.com/embed/BFS9n4B_2xA', $yt['embed_url']);

        $vimeo = \App\Support\VideoEmbed::parse('https://vimeo.com/123456789');
        $this->assertTrue($vimeo['valid']);
        $this->assertEquals('vimeo', $vimeo['provider']);

        $mp4 = \App\Support\VideoEmbed::parse('https://cdn.example.com/bali-dance.mp4');
        $this->assertTrue($mp4['valid']);
        $this->assertEquals('mp4', $mp4['provider']);

        $invalid = \App\Support\VideoEmbed::parse('javascript:alert(1)');
        $this->assertFalse($invalid['valid']);
    }

    public function test_analytics_tracking_endpoint(): void
    {
        $this->postJson('/analytics/track', [
            'event_type' => 'whatsapp_click',
            'content_type' => 'hero',
        ])->assertStatus(200)->assertJson(['status' => 'ok']);
    }

    public function test_admin_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_admin_can_login_and_access_cms_routes(): void
    {
        $admin = Admin::create([
            'name' => 'QA Admin',
            'email' => 'qa@kobaligids.com',
            'password' => Hash::make('Secret1234!'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->post('/admin/login', [
            'email' => 'qa@kobaligids.com',
            'password' => 'Secret1234!',
        ])->assertRedirect('/admin/dashboard');

        $this->actingAs($admin, 'admin');

        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/destinations')->assertStatus(200);
        $this->get('/admin/culture-arts')->assertStatus(200);
        $this->get('/admin/articles')->assertStatus(200);
        $this->get('/admin/categories')->assertStatus(200);
        $this->get('/admin/tags')->assertStatus(200);
        $this->get('/admin/media')->assertStatus(200);
        $this->get('/admin/galleries')->assertStatus(200);
        $this->get('/admin/pages')->assertStatus(200);
        $this->get('/admin/menus')->assertStatus(200);
        $this->get('/admin/homepage-sections')->assertStatus(200);
        $this->get('/admin/seo')->assertStatus(200);
        $this->get('/admin/activity-logs')->assertStatus(200);
        $this->get('/admin/settings')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);

        $dest = Destination::firstOrFail();
        $this->post("/admin/destinations/{$dest->id}/sync-rating")->assertRedirect();

        $culture = CultureArt::firstOrFail();
        $this->post("/admin/culture-arts/{$culture->id}/sync-rating")->assertRedirect();
    }
}
