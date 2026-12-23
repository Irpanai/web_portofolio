<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmationMail;
use App\Models\ClientProject;
use App\Models\GuestbookEntry;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioSetting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NextLevelPortfolioFeaturesTest extends TestCase
{
    public function test_booking_creates_inquiry_and_sends_ics_calendar_email(): void
    {
        Mail::fake();
        $createdId = null;

        try {
            $resp = $this->postJson('/book', [
                'name' => 'Rina HR',
                'email' => 'rina.hr@example.com',
                'day' => '2026-12-28',
                'slot' => '09:00 – 11:30 WITA',
                'duration' => 30,
                'channel' => 'Google Meet',
                'notes' => 'Technical interview for Full-Stack Engineer role.',
            ]);

            $resp->assertOk()
                ->assertJson(['success' => true]);

            $createdId = $resp->json('id');
            $this->assertNotNull($createdId);
            $this->assertStringContainsString('BEGIN:VCALENDAR', (string) $resp->json('ics'));

            Mail::assertSent(BookingConfirmationMail::class, function (BookingConfirmationMail $mail) {
                return $mail->hasTo('rina.hr@example.com')
                    && $mail->duration === 30
                    && str_contains($mail->icsContent, 'BEGIN:VEVENT');
            });
        } finally {
            if ($createdId) {
                PortfolioInquiry::where('id', $createdId)->delete();
            }
        }
    }

    public function test_status_page_and_ai_matchmaker_work(): void
    {
        $statusResp = $this->get('/status');
        $statusResp->assertOk()
            ->assertSee('All Systems Operational', false)
            ->assertSee('MySQL / TiDB Serverless', false);

        $matchPage = $this->get('/match');
        $matchPage->assertOk()
            ->assertSee('Skill Alignment Analyzer', false);

        $matchResp = $this->postJson('/match', [
            'query' => 'Looking for a Laravel, PHP, MySQL, Tailwind CSS, and ESP32 IoT engineer.',
            'lang' => 'en',
        ]);

        $matchResp->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure(['score', 'verdict', 'summary_en', 'summary_id', 'matched_skills', 'relevant_projects']);

        $this->assertGreaterThanOrEqual(75, $matchResp->json('score'));
    }

    public function test_share_print_bar_renders_on_note_detail(): void
    {
        $resp = $this->get('/notes/optimizing-laravel-vercel-pagespeed-all-green');
        $resp->assertOk()
            ->assertSee('Export / Print PDF', false)
            ->assertSee('Copy Link', false);
    }

    public function test_client_project_tracker_and_guestbook_lifecycle(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true, 'result' => true], 200),
        ]);

        $tempUser = User::create([
            'name' => 'Tracker Tester',
            'email' => 'tracker-tester-'.uniqid().'@example.com',
            'password' => Hash::make('Password123!'),
        ]);
        $code = 'MIA-TEST-'.strtoupper(substr(uniqid(), -4));
        $gbId = null;

        try {
            $saveTracker = $this->actingAs($tempUser)->postJson('/dashboard/tracker', [
                'tracking_code' => $code,
                'client_name' => 'PT Maju Bersama',
                'project_title' => 'Sistem Inventori Laravel',
                'status' => 'in_progress',
                'progress' => 65,
                'current_phase' => 'REST API & Dashboard',
                'eta_date' => '2026-12-31',
                'notes' => 'Auth and inventory CRUD deployed to staging.',
                'milestones_text' => "[x] Database Design\n[ ] Production Launch",
            ]);

            $saveTracker->assertOk()->assertJson(['success' => true]);

            $trackView = $this->get("/track/{$code}");
            $trackView->assertOk()
                ->assertSee('Sistem Inventori Laravel', false)
                ->assertSee('65%', false)
                ->assertSee('Database Design', false);

            // Guestbook submit + CMS delete
            $gbResp = $this->postJson('/guestbook', [
                'name' => 'Budi Dev',
                'role_badge' => 'Developer',
                'message' => 'Keren sekali arsitektur portofolio dan CMS-nya!',
            ]);
            $gbResp->assertOk()->assertJson(['success' => true]);
            $gbId = $gbResp->json('entry.id');

            $gbPage = $this->get('/guestbook');
            $gbPage->assertOk()
                ->assertSee('Budi Dev', false)
                ->assertSee('Keren sekali arsitektur portofolio dan CMS-nya!', false);

            $delGb = $this->actingAs($tempUser)->deleteJson("/dashboard/guestbook/{$gbId}");
            $delGb->assertOk()->assertJson(['success' => true]);
            $this->assertNull(GuestbookEntry::find($gbId));
            $gbId = null;
        } finally {
            ClientProject::where('tracking_code', $code)->delete();
            if ($gbId) {
                GuestbookEntry::where('id', $gbId)->delete();
            }
            $tempUser->delete();
            Cache::forget('portfolio_data');
        }
    }

    public function test_homepage_renders_work_process_faq_and_24h_pagespeed_api(): void
    {
        $origPs = PortfolioSetting::where('key', 'pagespeed_cache_json')->value('value');

        try {
            $home = $this->get('/');
            $home->assertOk()
                ->assertSee('PageSpeed &amp; Engineering Quality', false)
                ->assertSee('01 // DISCOVERY &amp; SCOPING', false)
                ->assertSee('id="faq-accordion"', false);

            $psResp = $this->getJson('/api/pagespeed');
            $psResp->assertOk()
                ->assertJson(['success' => true])
                ->assertJsonStructure([
                    'success',
                    'cached',
                    'data' => ['performance', 'accessibility', 'best_practices', 'seo', 'lcp', 'tbt', 'cls', 'fetched_at'],
                ]);

            // Second call within 24 hours must return cached: true
            $psCached = $this->getJson('/api/pagespeed');
            $psCached->assertOk()
                ->assertJson(['success' => true, 'cached' => true]);
        } finally {
            if ($origPs === null) {
                PortfolioSetting::where('key', 'pagespeed_cache_json')->delete();
            } else {
                PortfolioSetting::updateOrCreate(['key' => 'pagespeed_cache_json'], ['value' => $origPs]);
            }
            Cache::forget('portfolio_data');
        }
    }
}
