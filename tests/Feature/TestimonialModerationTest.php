<?php

namespace Tests\Feature;

use App\Models\PortfolioSetting;
use App\Models\PortfolioTestimonial;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TestimonialModerationTest extends TestCase
{
    public function test_public_testimonial_requires_cms_approval_to_appear_on_home(): void
    {
        $origAudit = PortfolioSetting::where('key', 'cms_audit_log_json')->value('value');
        $testiId = null;
        $uniqueQuote = 'Outstanding Laravel architecture and super fast delivery on our portal!';

        try {
            $submit = $this->postJson('/testimonials', [
                'name' => 'Budi Santoso',
                'role' => 'CTO @ Borneo Tech',
                'project' => 'Borneo Portal',
                'rating' => 5,
                'quote' => $uniqueQuote,
            ]);

            $submit->assertStatus(200)->assertJson(['success' => true]);
            $testiId = $submit->json('id');
            $this->assertNotNull($testiId);

            // Pending review must NOT appear publicly yet
            Cache::forget('portfolio_data');
            $this->get('/')
                ->assertStatus(200)
                ->assertDontSee($uniqueQuote);

            // Approve in CMS
            $user = User::factory()->make();
            $this->actingAs($user)
                ->postJson("/dashboard/testimonials/{$testiId}/status", ['status' => 'approved'])
                ->assertStatus(200)
                ->assertJson(['success' => true, 'status' => 'approved']);

            // Approved review NOW appears publicly
            $this->get('/')
                ->assertStatus(200)
                ->assertSee($uniqueQuote);

            // Reject hides it again
            $this->actingAs($user)
                ->postJson("/dashboard/testimonials/{$testiId}/status", ['status' => 'rejected'])
                ->assertStatus(200)
                ->assertJson(['success' => true, 'status' => 'rejected']);

            $this->get('/')
                ->assertStatus(200)
                ->assertDontSee($uniqueQuote);

            // Delete removes it
            $this->actingAs($user)
                ->deleteJson("/dashboard/testimonials/{$testiId}")
                ->assertStatus(200)
                ->assertJson(['success' => true]);

            $this->assertNull(PortfolioTestimonial::find($testiId));
            $testiId = null;
        } finally {
            if ($testiId !== null) {
                PortfolioTestimonial::where('id', $testiId)->delete();
            }
            if ($origAudit !== null) {
                PortfolioSetting::updateOrCreate(['key' => 'cms_audit_log_json'], ['value' => $origAudit]);
            } else {
                PortfolioSetting::where('key', 'cms_audit_log_json')->delete();
            }
            Cache::forget('portfolio_data');
        }
    }
}
