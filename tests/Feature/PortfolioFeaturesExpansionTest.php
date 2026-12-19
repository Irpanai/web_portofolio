<?php

namespace Tests\Feature;

use App\Models\PortfolioInquiry;
use App\Models\PortfolioSetting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioFeaturesExpansionTest extends TestCase
{
    public function test_notes_certificates_and_digital_card_pages_render(): void
    {
        Cache::forget('portfolio_data');

        $this->get('/notes')
            ->assertStatus(200)
            ->assertSee('Engineering Notes');

        $this->get('/notes/optimizing-laravel-vercel-pagespeed-all-green')
            ->assertStatus(200)
            ->assertSee('PageSpeed');

        $this->get('/notes/non-existent-article-slug')->assertStatus(404);

        $this->get('/certificates')
            ->assertStatus(200)
            ->assertSee('BNSP');

        $this->get('/card')
            ->assertStatus(200)
            ->assertSee('Save Contact (.vcf)');

        $vcard = $this->get('/card/vcard');
        $vcard->assertStatus(200);
        $this->assertStringContainsString('text/vcard', (string) $vcard->headers->get('Content-Type'));
        $this->assertStringContainsString('BEGIN:VCARD', $vcard->getContent());

        $this->get('/resume')
            ->assertStatus(200)
            ->assertSee('Print / Save PDF');

        $this->get('/now')
            ->assertStatus(200)
            ->assertSee("What I'm Doing Now", false);

        $this->get('/book')
            ->assertStatus(200)
            ->assertSee('Schedule a Quick Call');

        $og = $this->get('/og/note/optimizing-laravel-vercel-pagespeed-all-green');
        $og->assertStatus(200);
        $this->assertStringContainsString('image/svg+xml', (string) $og->headers->get('Content-Type'));
        $og->assertSee('<svg', false);

        $this->get('/non-existent-route-404')
            ->assertStatus(404)
            ->assertSee('404 ROUTE NOT FOUND');

        $feed = $this->get('/feed.xml');
        $feed->assertStatus(200);
        $this->assertStringContainsString('application/rss+xml', (string) $feed->headers->get('Content-Type'));
        $feed->assertSee('<rss version="2.0"', false);
    }

    public function test_reactions_and_analytics_reset_work_without_leaving_test_state(): void
    {
        $origReactions = PortfolioSetting::where('key', 'reactions_json')->value('value');
        $origHome = PortfolioSetting::where('key', 'analytics_home_views')->value('value');
        $origAudit = PortfolioSetting::where('key', 'cms_audit_log_json')->value('value');

        try {
            $react = $this->postJson('/react', [
                'type' => 'note',
                'slug' => 'optimizing-laravel-vercel-pagespeed-all-green',
            ]);
            $react->assertStatus(200)->assertJson(['success' => true]);
            $this->assertGreaterThanOrEqual(1, (int) $react->json('count'));

            $user = User::factory()->make();
            $this->actingAs($user)
                ->postJson('/dashboard/analytics/reset')
                ->assertStatus(200)
                ->assertJson(['success' => true]);

            $this->assertSame('0', PortfolioSetting::where('key', 'analytics_home_views')->value('value'));

            $this->actingAs($user)
                ->postJson('/dashboard/cache/clear')
                ->assertStatus(200)
                ->assertJson(['success' => true]);

            Http::fake([
                'api.telegram.org/*' => Http::response(['ok' => true], 200),
            ]);

            $this->actingAs($user)
                ->postJson('/dashboard/test-telegram', [
                    'token' => '123456:fake-token',
                    'chat_id' => '999999',
                ])
                ->assertStatus(200)
                ->assertJson(['success' => true]);
        } finally {
            foreach ([
                'reactions_json' => $origReactions,
                'analytics_home_views' => $origHome,
                'cms_audit_log_json' => $origAudit,
            ] as $key => $val) {
                if ($val !== null) {
                    PortfolioSetting::updateOrCreate(['key' => $key], ['value' => $val]);
                } else {
                    PortfolioSetting::where('key', $key)->delete();
                }
            }
            Cache::forget('portfolio_data');
        }
    }

    public function test_honeypot_silently_drops_spam_inquiries(): void
    {
        $beforeCount = PortfolioInquiry::count();

        $this->postJson('/inquiry', [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.example',
            'message' => 'Buy cheap SEO links',
            'website' => 'https://spam.example',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->assertSame($beforeCount, PortfolioInquiry::count());
    }

    public function test_sitemap_includes_new_public_routes(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertSee('/notes', false);
        $response->assertSee('/certificates', false);
        $response->assertSee('/card', false);
    }

    public function test_inquiry_status_pipeline_and_cms_export_work_for_authenticated_user(): void
    {
        $user = User::factory()->make();
        $inquiry = PortfolioInquiry::create([
            'name' => 'Test Pipeline User',
            'email' => 'pipeline@example.com',
            'category' => 'Web Platform',
            'message' => 'Testing status pipeline.',
            'status' => 'new',
            'is_read' => false,
        ]);

        try {
            $this->actingAs($user)
                ->postJson("/dashboard/inquiries/{$inquiry->id}/status", ['status' => 'in_progress'])
                ->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'status' => 'in_progress',
                    'is_read' => true,
                ]);

            $inquiry->refresh();
            $this->assertSame('in_progress', $inquiry->status);
            $this->assertTrue((bool) $inquiry->is_read);

            $export = $this->actingAs($user)->get('/dashboard/export-json');
            $export->assertStatus(200);
            $decoded = json_decode($export->getContent(), true);
            $this->assertIsArray($decoded);
            $this->assertArrayHasKey('settings', $decoded);
            $this->assertArrayNotHasKey('telegram_bot_token', $decoded['settings']);
        } finally {
            $inquiry->delete();
        }
    }
}
