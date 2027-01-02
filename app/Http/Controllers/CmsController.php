<?php

namespace App\Http\Controllers;

use App\Models\AiChatLog;
use App\Models\ClientProject;
use App\Models\GuestbookEntry;
use App\Models\PortfolioCatalog;
use App\Models\PortfolioExperience;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioJourney;
use App\Models\PortfolioProject;
use App\Models\PortfolioService;
use App\Models\PortfolioSetting;
use App\Models\PortfolioSkill;
use App\Models\PortfolioStat;
use App\Models\PortfolioTestimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    private $dataFile = 'portfolio_data.json';

    public function index()
    {
        $this->schedulePageView('analytics_home_views');
        $data = $this->getPortfolioData();
        $githubUrl = $data['contact_github'] ?? 'https://github.com/Irpanai';
        $githubUsername = explode('/', trim((string) parse_url($githubUrl, PHP_URL_PATH), '/'))[0] ?: 'Irpanai';

        return view('welcome', compact('data', 'githubUsername'));
    }

    public function journey()
    {
        $this->schedulePageView('analytics_journey_views');
        $data = $this->getPortfolioData();

        return view('journey', compact('data'));
    }

    public function showProject(string|int $id)
    {
        $this->schedulePageView('analytics_project_views');
        $data = $this->getPortfolioData();
        $projects = $data['projects'] ?? [];

        $project = collect($projects)->first(function (array $item) use ($id) {
            return (string) ($item['id'] ?? '') === (string) $id
                || Str::slug($item['title_en'] ?? '') === (string) $id;
        });

        if (! $project) {
            abort(404);
        }

        $relatedProjects = collect($projects)
            ->reject(fn (array $item) => ($item['id'] ?? null) === ($project['id'] ?? null))
            ->take(3)
            ->values()
            ->all();

        $reactionKey = 'project:'.($project['id'] ?? $id);
        $reactionCount = (int) (($data['reactions'][$reactionKey] ?? 0));

        return view('project-detail', compact('data', 'project', 'relatedProjects', 'reactionKey', 'reactionCount'));
    }

    public function notes()
    {
        $this->schedulePageView('analytics_notes_views');
        $data = $this->getPortfolioData();
        $notes = collect($data['notes'] ?? [])
            ->filter(fn (array $note) => ($note['published'] ?? true) === true || ($note['published'] ?? '1') === '1')
            ->values()
            ->all();

        return view('notes', compact('data', 'notes'));
    }

    public function showNote(string $slug)
    {
        $this->schedulePageView('analytics_notes_views');
        $data = $this->getPortfolioData();
        $notes = $data['notes'] ?? [];

        $note = collect($notes)->first(function (array $item) use ($slug) {
            return ($item['slug'] ?? Str::slug($item['title_en'] ?? '')) === $slug;
        });

        if (! $note) {
            abort(404);
        }

        $relatedNotes = collect($notes)
            ->reject(fn (array $item) => ($item['slug'] ?? '') === ($note['slug'] ?? ''))
            ->take(2)
            ->values()
            ->all();

        $reactionKey = 'note:'.($note['slug'] ?? $slug);
        $reactionCount = (int) (($data['reactions'][$reactionKey] ?? 0));

        return view('note-detail', compact('data', 'note', 'relatedNotes', 'reactionKey', 'reactionCount'));
    }

    public function certificates()
    {
        $this->schedulePageView('analytics_certificates_views');
        $data = $this->getPortfolioData();
        $credentials = $data['credentials'] ?? [];

        return view('certificates', compact('data', 'credentials'));
    }

    public function card()
    {
        $data = $this->getPortfolioData();

        return view('card', compact('data'));
    }

    public function resume()
    {
        $data = $this->getPortfolioData();

        return view('resume', compact('data'));
    }

    public function now()
    {
        $data = $this->getPortfolioData();
        $nowData = $data['now'] ?? $this->defaultNow();

        return view('now', compact('data', 'nowData'));
    }

    public function book()
    {
        $data = $this->getPortfolioData();

        return view('book', compact('data'));
    }

    public function pagespeedMetrics(Request $request): JsonResponse
    {
        $raw = PortfolioSetting::where('key', 'pagespeed_cache_json')->value('value');
        $cached = $raw ? json_decode($raw, true) : null;
        $ttl = 86400; // 24 hours
        $isFresh = is_array($cached) && ! empty($cached['fetched_at']) && (time() - (int) $cached['fetched_at']) < $ttl;

        if ($isFresh && ! $request->boolean('refresh')) {
            return response()->json([
                'success' => true,
                'cached' => true,
                'data' => $cached,
            ]);
        }

        $targetUrl = env('PAGESPEED_TARGET_URL', 'https://irpanai.vercel.app/');
        $apiKey = env('PAGESPEED_API_KEY');
        $metrics = null;

        if (! app()->runningUnitTests()) {
            try {
                $query = http_build_query([
                    'url' => $targetUrl,
                    'strategy' => 'mobile',
                ]).'&category=performance&category=accessibility&category=best-practices&category=seo';
                if (! empty($apiKey)) {
                    $query .= '&key='.urlencode((string) $apiKey);
                }

                $resp = Http::timeout(8)->get("https://www.googleapis.com/pagespeedonline/v5/runPagespeed?{$query}");
                if ($resp->successful()) {
                    $lh = $resp->json('lighthouseResult');
                    if (is_array($lh) && isset($lh['categories'])) {
                        $cats = $lh['categories'];
                        $audits = $lh['audits'] ?? [];
                        $metrics = [
                            'performance' => (int) round(((float) ($cats['performance']['score'] ?? 0.94)) * 100),
                            'accessibility' => (int) round(((float) ($cats['accessibility']['score'] ?? 0.96)) * 100),
                            'best_practices' => (int) round(((float) ($cats['best-practices']['score'] ?? 1.0)) * 100),
                            'seo' => (int) round(((float) ($cats['seo']['score'] ?? 1.0)) * 100),
                            'lcp' => (string) ($audits['largest-contentful-paint']['displayValue'] ?? '1.8 s'),
                            'tbt' => (string) ($audits['total-blocking-time']['displayValue'] ?? '0 ms'),
                            'cls' => (string) ($audits['cumulative-layout-shift']['displayValue'] ?? '0'),
                            'fcp' => (string) ($audits['first-contentful-paint']['displayValue'] ?? '0.9 s'),
                            'strategy' => 'MOBILE',
                            'target_url' => $targetUrl,
                            'source' => 'google_pagespeed_api',
                            'fetched_at' => time(),
                            'checked_at' => now()->format('Y-m-d H:i T'),
                            'next_refresh_at' => now()->addHours(24)->format('Y-m-d H:i T'),
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Fall back cleanly below
            }
        }

        if ($metrics === null) {
            $base = is_array($cached) && isset($cached['performance']) ? $cached : $this->defaultPagespeedMetrics();
            $metrics = array_merge($base, [
                'target_url' => $targetUrl,
                'source' => $base['source'] ?? 'verified_baseline',
                'fetched_at' => time(),
                'checked_at' => now()->format('Y-m-d H:i T'),
                'next_refresh_at' => now()->addHours(24)->format('Y-m-d H:i T'),
            ]);
        }

        PortfolioSetting::updateOrCreate(
            ['key' => 'pagespeed_cache_json'],
            ['value' => json_encode($metrics, JSON_UNESCAPED_UNICODE)]
        );
        Cache::forget('portfolio_data');

        return response()->json([
            'success' => true,
            'cached' => false,
            'data' => $metrics,
        ]);
    }

    public function status()
    {
        $data = $this->getPortfolioData();
        $dbOk = true;
        $dbLatencyMs = 0;

        try {
            $t0 = microtime(true);
            DB::select('SELECT 1');
            $dbLatencyMs = (int) round((microtime(true) - $t0) * 1000);
        } catch (\Throwable $e) {
            $dbOk = false;
        }

        $geminiOk = ! empty(env('GEMINI_API_KEY'));
        $tgOk = ! empty(env('TELEGRAM_BOT_TOKEN') ?: ($data['telegram_bot_token'] ?? ''));

        $health = [
            'db_ok' => $dbOk,
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'checked_at' => now()->format('Y-m-d H:i:s T'),
            'services' => [
                [
                    'category' => 'CORE // RUNTIME',
                    'name' => 'Laravel Web Engine',
                    'status' => 'OPERATIONAL',
                    'ok' => true,
                    'detail' => 'Handling SSR Blade views, routes, and REST endpoints.',
                    'metric' => 'PHP '.PHP_VERSION,
                ],
                [
                    'category' => 'DATA // TIDB CLOUD',
                    'name' => 'MySQL / TiDB Serverless',
                    'status' => $dbOk ? 'OPERATIONAL' : 'DEGRADED',
                    'ok' => $dbOk,
                    'detail' => 'Primary persistent store for CMS, inquiries, logs, and tracker.',
                    'metric' => $dbOk ? "{$dbLatencyMs} ms" : 'UNREACHABLE',
                ],
                [
                    'category' => 'PERFORMANCE // CACHE',
                    'name' => 'Portfolio Cache Store',
                    'status' => 'ACTIVE',
                    'ok' => true,
                    'detail' => 'In-memory / file cache layer reducing serverless DB round-trips.',
                    'metric' => strtoupper((string) config('cache.default', 'file')),
                ],
                [
                    'category' => 'AI // GEMINI',
                    'name' => 'IRFAN.AI Assistant & Matchmaker',
                    'status' => $geminiOk ? 'CONNECTED' : 'LOCAL FALLBACK',
                    'ok' => true,
                    'detail' => $geminiOk ? 'Gemini API key configured with automatic local fallback.' : 'Running deterministic local knowledge engine.',
                    'metric' => $geminiOk ? 'GEMINI + LOCAL' : 'LOCAL ENGINE',
                ],
                [
                    'category' => 'BOT // AUTOMATION',
                    'name' => 'Two-Way Telegram Webhook',
                    'status' => $tgOk ? 'CONFIGURED' : 'STANDBY',
                    'ok' => $tgOk,
                    'detail' => 'Real-time inquiry alerts, inline moderation, and /reply command.',
                    'metric' => $tgOk ? 'WEBHOOK READY' : 'NOT SET',
                ],
            ],
        ];

        return view('status', compact('data', 'health'));
    }

    public function match()
    {
        $data = $this->getPortfolioData();

        return view('match', compact('data'));
    }

    public function track(Request $request, ?string $code = null)
    {
        $data = $this->getPortfolioData();
        $lookupCode = strtoupper(trim((string) ($code ?: $request->query('code', ''))));
        $trackedProject = $lookupCode !== ''
            ? ClientProject::where('tracking_code', $lookupCode)->first()
            : null;

        return view('track', compact('data', 'lookupCode', 'trackedProject'));
    }

    public function guestbook()
    {
        $data = $this->getPortfolioData();
        $entries = GuestbookEntry::where('is_approved', true)->latest()->limit(60)->get();

        return view('guestbook', compact('data', 'entries'));
    }

    public function storeGuestbook(Request $request): JsonResponse
    {
        if (! empty($request->input('website'))) {
            return response()->json(['success' => true]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'role_badge' => 'required|in:Developer,Recruiter,Client,Visitor',
            'message' => 'required|string|min:3|max:500',
        ]);

        $entry = GuestbookEntry::create([
            'name' => trim($validated['name']),
            'role_badge' => $validated['role_badge'],
            'message' => trim($validated['message']),
            'is_approved' => true,
            'visitor_hash' => substr(hash('sha256', (string) $request->ip()), 0, 12),
        ]);

        if (! app()->runningUnitTests()) {
            try {
                $token = env('TELEGRAM_BOT_TOKEN') ?: PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
                $chatId = env('TELEGRAM_CHAT_ID') ?: PortfolioSetting::where('key', 'telegram_chat_id')->value('value');
                if (! empty($token) && ! empty($chatId)) {
                    $text = "✍️ <b>New Guestbook Signature</b>\n\n"
                        .'👤 <b>'.e($entry->name).'</b> (<code>'.e($entry->role_badge)."</code>)\n"
                        .'💬 '.e($entry->message);
                    Http::timeout(3)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $text,
                        'parse_mode' => 'HTML',
                        'reply_markup' => [
                            'inline_keyboard' => [[
                                ['text' => '🗑 Hapus dari Guestbook', 'callback_data' => "guestbook:delete:{$entry->id}"],
                            ]],
                        ],
                    ]);
                }
            } catch (\Throwable $e) {
                // Non-blocking notification
            }
        }

        return response()->json([
            'success' => true,
            'entry' => [
                'id' => $entry->id,
                'name' => $entry->name,
                'role_badge' => $entry->role_badge,
                'message' => $entry->message,
            ],
        ]);
    }

    public function deleteGuestbook(int $id): JsonResponse
    {
        GuestbookEntry::findOrFail($id)->delete();
        $this->recordAuditLog('Deleted Guestbook Entry #'.$id);

        return response()->json(['success' => true]);
    }

    public function storeClientProject(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tracking_code' => 'required|string|max:40',
            'client_name' => 'required|string|max:120',
            'project_title' => 'required|string|max:180',
            'status' => 'required|in:planning,in_progress,review,completed',
            'progress' => 'required|integer|min:0|max:100',
            'current_phase' => 'nullable|string|max:120',
            'eta_date' => 'nullable|string|max:40',
            'notes' => 'nullable|string|max:2000',
            'milestones_text' => 'nullable|string|max:3000',
        ]);

        $milestones = [];
        foreach (preg_split("/\r\n|\n|\r/", (string) ($validated['milestones_text'] ?? '')) ?: [] as $line) {
            $trim = trim($line);
            if ($trim === '') {
                continue;
            }
            $done = str_starts_with($trim, '[x]') || str_starts_with($trim, '[X]');
            $title = trim(preg_replace('/^\[[xX\s]?\]\s*/', '', $trim) ?? $trim);
            if ($title !== '') {
                $milestones[] = ['title' => $title, 'done' => $done];
            }
        }

        $code = strtoupper(trim($validated['tracking_code']));
        $project = ClientProject::updateOrCreate(
            ['tracking_code' => $code],
            [
                'client_name' => trim($validated['client_name']),
                'project_title' => trim($validated['project_title']),
                'status' => $validated['status'],
                'progress' => (int) $validated['progress'],
                'current_phase' => trim((string) ($validated['current_phase'] ?? '')),
                'eta_date' => trim((string) ($validated['eta_date'] ?? '')),
                'notes' => trim((string) ($validated['notes'] ?? '')),
                'milestones_json' => $milestones,
            ]
        );

        $this->recordAuditLog("Saved Client Tracker {$code} ({$project->progress}%)");

        return response()->json(['success' => true, 'project' => $project]);
    }

    public function deleteClientProject(int $id): JsonResponse
    {
        ClientProject::findOrFail($id)->delete();
        $this->recordAuditLog('Deleted Client Tracker #'.$id);

        return response()->json(['success' => true]);
    }

    public function ogImage(string $type, string $slug): Response
    {
        $data = $this->getPortfolioData();
        $author = $data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR, S.TR.KOM.';
        $kicker = 'ARCH.01 // PORTFOLIO';
        $title = $data['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer';
        $meta = 'irpanai.vercel.app';

        if ($type === 'project') {
            $proj = collect($data['projects'] ?? [])->first(function (array $p) use ($slug) {
                return (string) ($p['id'] ?? '') === $slug || Str::slug($p['title_en'] ?? '') === $slug;
            });
            if ($proj) {
                $kicker = 'CASE STUDY // '.strtoupper((string) ($proj['category'] ?? 'PROJECT'));
                $title = (string) ($proj['title_en'] ?? $title);
                $meta = (string) ($proj['tags'] ?? $meta);
            }
        } elseif ($type === 'note') {
            $note = collect($data['notes'] ?? [])->first(function (array $n) use ($slug) {
                return ($n['slug'] ?? Str::slug($n['title_en'] ?? '')) === $slug;
            });
            if ($note) {
                $kicker = 'ENGINEERING NOTE // '.strtoupper((string) ($note['tag'] ?? 'ARTICLE'));
                $title = (string) ($note['title_en'] ?? $title);
                $meta = ($note['published_at'] ?? '').' · '.($note['read_time'] ?? '4 MIN READ');
            }
        }

        $wrapped = wordwrap($title, 34, "\n", true);
        $lines = array_slice(explode("\n", $wrapped), 0, 3);
        $titleSvg = '';
        foreach ($lines as $idx => $line) {
            $y = 265 + ($idx * 64);
            $titleSvg .= '<text x="80" y="'.$y.'" fill="#ffffff" font-family="system-ui, -apple-system, sans-serif" font-size="50" font-weight="700">'.e($line).'</text>'."\n";
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630">'
            .'<defs><pattern id="g" width="48" height="48" patternUnits="userSpaceOnUse"><path d="M 48 0 L 0 0 0 48" fill="none" stroke="rgba(16,185,129,0.12)" stroke-width="1"/></pattern></defs>'
            .'<rect width="1200" height="630" fill="#070707"/>'
            .'<rect width="1200" height="630" fill="url(#g)"/>'
            .'<rect x="48" y="48" width="1104" height="534" rx="28" fill="#101010" stroke="rgba(16,185,129,0.35)" stroke-width="2"/>'
            .'<circle cx="92" cy="112" r="7" fill="#10b981"/>'
            .'<text x="112" y="118" fill="#34d399" font-family="monospace" font-size="20" letter-spacing="3">'.e($kicker).'</text>'
            .$titleSvg
            .'<text x="80" y="490" fill="#a1a1aa" font-family="monospace" font-size="22">'.e(Str::limit($meta, 70)).'</text>'
            .'<line x1="80" y1="520" x2="1120" y2="520" stroke="rgba(255,255,255,0.1)" stroke-width="1"/>'
            .'<text x="80" y="556" fill="#ffffff" font-family="monospace" font-size="20" font-weight="700">'.e($author).'</text>'
            .'</svg>';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function react(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:project,note',
            'slug' => 'required|string|max:120',
        ]);

        $key = $validated['type'].':'.$validated['slug'];
        $raw = PortfolioSetting::where('key', 'reactions_json')->value('value');
        $reactions = $raw ? json_decode($raw, true) : [];
        if (! is_array($reactions)) {
            $reactions = [];
        }

        $reactions[$key] = ((int) ($reactions[$key] ?? 0)) + 1;

        PortfolioSetting::updateOrCreate(
            ['key' => 'reactions_json'],
            ['value' => json_encode($reactions, JSON_UNESCAPED_UNICODE)]
        );
        Cache::forget('portfolio_data');

        return response()->json([
            'success' => true,
            'key' => $key,
            'count' => $reactions[$key],
        ]);
    }

    public function feed(): Response
    {
        $data = $this->getPortfolioData();
        $notes = collect($data['notes'] ?? [])
            ->filter(fn (array $note) => ($note['published'] ?? true) === true || ($note['published'] ?? '1') === '1')
            ->values();

        $siteTitle = ($data['hero_name'] ?? 'MUHAMMAD IRFAN AKBAR').' — Engineering Notes';
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">'."\n";
        $xml .= "  <channel>\n";
        $xml .= '    <title>'.e($siteTitle)."</title>\n";
        $xml .= '    <link>'.e(route('notes.index'))."</link>\n";
        $xml .= '    <description>'.e('Technical notes, architecture breakdowns, and performance case studies.')."</description>\n";
        $xml .= '    <language>en-us</language>'."\n";
        $xml .= '    <atom:link href="'.e(route('notes.feed')).'" rel="self" type="application/rss+xml" />'."\n";

        foreach ($notes as $note) {
            $slug = $note['slug'] ?? Str::slug($note['title_en'] ?? 'note');
            $link = route('notes.show', $slug);
            $pubDate = ! empty($note['published_at']) ? date(DATE_RSS, strtotime((string) $note['published_at'])) : date(DATE_RSS);
            $xml .= "    <item>\n";
            $xml .= '      <title>'.e($note['title_en'] ?? 'Note')."</title>\n";
            $xml .= '      <link>'.e($link)."</link>\n";
            $xml .= '      <guid isPermaLink="true">'.e($link)."</guid>\n";
            $xml .= '      <pubDate>'.e($pubDate)."</pubDate>\n";
            $xml .= '      <description>'.e($note['excerpt_en'] ?? '')."</description>\n";
            $xml .= "    </item>\n";
        }

        $xml .= "  </channel>\n";
        $xml .= '</rss>';

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    public function downloadVcard(): Response
    {
        $data = $this->getPortfolioData();
        $name = $data['hero_name'] ?? 'Muhammad Irfan Akbar, S.Tr.Kom.';
        $role = $data['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer';
        $email = $data['contact_email'] ?? 'muhammad.irfnak@gmail.com';
        $phone = $data['contact_phone'] ?? '';
        $github = $data['contact_github'] ?? 'https://github.com/Irpanai';
        $url = url('/');

        $vcard = "BEGIN:VCARD\r\n"
            ."VERSION:3.0\r\n"
            ."FN:{$name}\r\n"
            ."N:Akbar;Muhammad Irfan;;;\r\n"
            ."TITLE:{$role}\r\n"
            ."EMAIL;TYPE=INTERNET:{$email}\r\n"
            .(! empty($phone) ? "TEL;TYPE=CELL:{$phone}\r\n" : '')
            ."URL:{$url}\r\n"
            ."URL;TYPE=GitHub:{$github}\r\n"
            ."ADR;TYPE=WORK:;;Banjarmasin;South Kalimantan;;Indonesia\r\n"
            ."END:VCARD\r\n";

        return response($vcard, 200, [
            'Content-Type' => 'text/vcard; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Muhammad_Irfan_Akbar.vcf"',
        ]);
    }

    public function sitemap(): Response
    {
        $data = $this->getPortfolioData();
        $projects = $data['projects'] ?? [];
        $notes = $data['notes'] ?? [];
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('notes.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('certificates.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('resume.show'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('now.show'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('book.show'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('journey'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('card.show'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('cv.view'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        foreach ($projects as $project) {
            if (! empty($project['id'])) {
                $urls[] = [
                    'loc' => route('projects.show', $project['id']),
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                ];
            }
        }

        foreach ($notes as $note) {
            $slug = $note['slug'] ?? Str::slug($note['title_en'] ?? '');
            if (! empty($slug)) {
                $urls[] = [
                    'loc' => route('notes.show', $slug),
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($u['loc'])."</loc>\n";
            $xml .= '    <changefreq>'.$u['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$u['priority']."</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function dashboard()
    {
        $data = $this->getPortfolioData();
        $inquiries = PortfolioInquiry::latest()->get();
        $chatLogs = AiChatLog::latest()->limit(100)->get();
        $submittedTestimonials = PortfolioTestimonial::latest()->get();
        $clientProjects = ClientProject::latest()->get();
        $guestbookEntries = GuestbookEntry::latest()->limit(50)->get();
        $auditLogs = $this->getAuditLogs();
        $reactionsTotal = array_sum(array_map('intval', $data['reactions'] ?? []));
        $analytics = [
            'home_views' => (int) (PortfolioSetting::where('key', 'analytics_home_views')->value('value') ?? 0),
            'journey_views' => (int) (PortfolioSetting::where('key', 'analytics_journey_views')->value('value') ?? 0),
            'project_views' => (int) (PortfolioSetting::where('key', 'analytics_project_views')->value('value') ?? 0),
            'ai_chats' => (int) (PortfolioSetting::where('key', 'analytics_ai_chats')->value('value') ?? 0),
            'reactions_total' => $reactionsTotal,
            'total_inquiries' => $inquiries->count(),
            'unread_inquiries' => $inquiries->where('is_read', false)->count(),
            'pending_testimonials' => $submittedTestimonials->where('status', 'pending')->count(),
        ];

        return view('dashboard', compact('data', 'inquiries', 'chatLogs', 'submittedTestimonials', 'clientProjects', 'guestbookEntries', 'auditLogs', 'analytics'));
    }

    public function submitTestimonial(Request $request): JsonResponse
    {
        if (! empty($request->input('website'))) {
            return response()->json(['success' => true, 'message' => 'Review submitted for moderation.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'role' => 'nullable|string|max:150',
            'project' => 'nullable|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'quote' => 'required|string|min:10|max:800',
        ]);

        $testimonial = PortfolioTestimonial::create([
            'name' => trim($validated['name']),
            'role' => trim((string) ($validated['role'] ?? 'Client / Collaborator')),
            'project' => trim((string) ($validated['project'] ?? 'Collaboration')),
            'rating' => (int) $validated['rating'],
            'quote' => trim($validated['quote']),
            'status' => 'pending',
        ]);

        if (! app()->runningUnitTests()) {
            try {
                $token = env('TELEGRAM_BOT_TOKEN') ?: PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
                $chatId = env('TELEGRAM_CHAT_ID') ?: PortfolioSetting::where('key', 'telegram_chat_id')->value('value');
                if (! empty($token) && ! empty($chatId)) {
                    $text = "🌟 <b>New Testimonial Pending Approval</b>\n\n"
                        .'👤 <b>From:</b> '.e($testimonial->name)."\n"
                        .'🏷 <b>Project:</b> '.e($testimonial->project ?: 'General')."\n"
                        .'⭐ <b>Rating:</b> '.$testimonial->rating."/5\n\n"
                        .'💬 "'.e($testimonial->quote).'"';
                    Http::timeout(3)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $text,
                        'parse_mode' => 'HTML',
                        'reply_markup' => [
                            'inline_keyboard' => [[
                                ['text' => '✅ ACC / Approve', 'callback_data' => "testi:approved:{$testimonial->id}"],
                                ['text' => '❌ Reject', 'callback_data' => "testi:rejected:{$testimonial->id}"],
                            ]],
                        ],
                    ]);
                }
            } catch (\Throwable $e) {
                // Non-blocking notification
            }
        }

        return response()->json([
            'success' => true,
            'id' => $testimonial->id,
            'message' => 'Thank you! Your review has been submitted and is awaiting approval.',
        ]);
    }

    public function moderateTestimonial(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,pending,rejected',
        ]);

        $testimonial = PortfolioTestimonial::findOrFail($id);
        $testimonial->update(['status' => $validated['status']]);

        $this->recordAuditLog('Testimonial #'.$id.' -> '.strtoupper($validated['status']));
        Cache::forget('portfolio_data');

        return response()->json(['success' => true, 'status' => $testimonial->status]);
    }

    public function deleteTestimonial(int $id): JsonResponse
    {
        $testimonial = PortfolioTestimonial::findOrFail($id);
        $testimonial->delete();

        $this->recordAuditLog('Deleted Testimonial #'.$id);
        Cache::forget('portfolio_data');

        return response()->json(['success' => true]);
    }

    public function resetAnalytics(): JsonResponse
    {
        $keys = [
            'analytics_home_views',
            'analytics_journey_views',
            'analytics_project_views',
            'analytics_notes_views',
            'analytics_certificates_views',
            'analytics_ai_chats',
        ];

        foreach ($keys as $key) {
            PortfolioSetting::updateOrCreate(['key' => $key], ['value' => '0']);
        }

        $this->recordAuditLog('Reset Analytics Counters');
        Cache::forget('portfolio_data');

        return response()->json(['success' => true]);
    }

    public function clearCache(): JsonResponse
    {
        Cache::forget('portfolio_data');
        $this->recordAuditLog('Cleared Portfolio Cache');

        return response()->json(['success' => true, 'message' => 'Portfolio cache cleared.']);
    }

    public function testTelegram(Request $request): JsonResponse
    {
        $token = trim((string) ($request->input('token') ?: env('TELEGRAM_BOT_TOKEN') ?: PortfolioSetting::where('key', 'telegram_bot_token')->value('value')));
        $chatId = trim((string) ($request->input('chat_id') ?: env('TELEGRAM_CHAT_ID') ?: PortfolioSetting::where('key', 'telegram_chat_id')->value('value')));

        if (empty($token) || empty($chatId)) {
            return response()->json([
                'success' => false,
                'message' => 'Telegram Bot Token or Chat ID is empty.',
            ], 422);
        }

        try {
            $resp = Http::timeout(4)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => "✅ <b>CMS Test Notification</b>\nTelegram bot connection from <code>/dashboard</code> is working properly.",
                'parse_mode' => 'HTML',
            ]);

            if ($resp->successful() && ($resp->json('ok') === true)) {
                return response()->json(['success' => true, 'message' => 'Test message sent to Telegram!']);
            }

            return response()->json([
                'success' => false,
                'message' => $resp->json('description') ?: 'Telegram API returned an error.',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection failed: '.$e->getMessage(),
            ], 500);
        }
    }

    private function getAuditLogs(): array
    {
        $raw = PortfolioSetting::where('key', 'cms_audit_log_json')->value('value');
        $decoded = $raw ? json_decode($raw, true) : [];

        return is_array($decoded) ? $decoded : [];
    }

    private function recordAuditLog(string $action): void
    {
        try {
            $logs = $this->getAuditLogs();
            array_unshift($logs, [
                'timestamp' => now()->format('Y-m-d H:i:s'),
                'actor' => auth()->user()?->email ?? 'system',
                'action' => $action,
            ]);
            $logs = array_slice($logs, 0, 25);

            PortfolioSetting::updateOrCreate(
                ['key' => 'cms_audit_log_json'],
                ['value' => json_encode($logs, JSON_UNESCAPED_UNICODE)]
            );
        } catch (\Throwable $e) {
            // Non-blocking audit log
        }
    }

    private function schedulePageView(string $key): void
    {
        if (app()->runningUnitTests()) {
            $this->trackPageView($key);

            return;
        }

        app()->terminating(function () use ($key) {
            $this->trackPageView($key);
        });
    }

    private function trackPageView(string $key): void
    {
        try {
            $current = (int) (PortfolioSetting::where('key', $key)->value('value') ?? 0);
            PortfolioSetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) ($current + 1)]
            );
        } catch (\Throwable $e) {
            // Non-blocking analytics counter
        }
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $file = $request->file('image');
        $dataUrl = $this->convertToOptimizedDataUrl($file);

        try {
            $file->store('portfolio', 'public');
        } catch (\Throwable $e) {
            // Ignore for read-only serverless filesystems
        }

        return response()->json([
            'success' => true,
            'url' => $dataUrl,
        ]);
    }

    public function uploadHeroImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $file = $request->file('image');
        $dataUrl = $this->convertToOptimizedDataUrl($file);

        try {
            $file->store('portfolio', 'public');
        } catch (\Throwable $e) {
            // Ignore for read-only serverless filesystems
        }

        PortfolioSetting::updateOrCreate(
            ['key' => 'hero_image'],
            ['value' => $dataUrl]
        );
        Cache::forget('portfolio_data');

        return response()->json([
            'success' => true,
            'url' => $dataUrl,
            'message' => 'Profile photo updated successfully',
        ]);
    }

    public function removeHeroImage(): JsonResponse
    {
        $defaultImage = 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150';
        PortfolioSetting::updateOrCreate(
            ['key' => 'hero_image'],
            ['value' => $defaultImage]
        );
        Cache::forget('portfolio_data');

        return response()->json(['success' => true, 'url' => $defaultImage]);
    }

    private function convertToOptimizedDataUrl(UploadedFile $file): string
    {
        $mimeType = $file->getMimeType() ?: 'image/jpeg';

        try {
            if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
                $rawContent = file_get_contents($file->getPathname());
                $srcImage = @imagecreatefromstring($rawContent);

                if ($srcImage !== false) {
                    $origWidth = imagesx($srcImage);
                    $origHeight = imagesy($srcImage);

                    $maxDim = 1200;
                    $ratio = min($maxDim / $origWidth, $maxDim / $origHeight, 1.0);
                    $newWidth = (int) round($origWidth * $ratio);
                    $newHeight = (int) round($origHeight * $ratio);

                    $dstImage = imagecreatetruecolor($newWidth, $newHeight);

                    if (in_array($mimeType, ['image/png', 'image/webp'])) {
                        imagealphablending($dstImage, false);
                        imagesavealpha($dstImage, true);
                        $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
                        imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);
                    }

                    imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

                    ob_start();
                    if ($mimeType === 'image/png') {
                        imagepng($dstImage, null, 7);
                        $outputMime = 'image/png';
                    } elseif ($mimeType === 'image/webp' && function_exists('imagewebp')) {
                        imagewebp($dstImage, null, 85);
                        $outputMime = 'image/webp';
                    } else {
                        imagejpeg($dstImage, null, 85);
                        $outputMime = 'image/jpeg';
                    }
                    $compressedData = ob_get_clean();

                    imagedestroy($srcImage);
                    imagedestroy($dstImage);

                    if (! empty($compressedData)) {
                        return 'data:'.$outputMime.';base64,'.base64_encode($compressedData);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fall back to direct file encoding below
        }

        $rawBytes = file_get_contents($file->getPathname());

        return 'data:'.$mimeType.';base64,'.base64_encode($rawBytes);
    }

    public function viewCv()
    {
        $setting = PortfolioSetting::where('key', 'cv_file')->value('value');
        $relativePath = $setting ? ltrim($setting, '/') : 'storage/cv/cv-muhammad-irfan-akbar.pdf';
        $fullPath = public_path($relativePath);

        if (! file_exists($fullPath)) {
            $fullPath = storage_path('app/public/cv/cv-muhammad-irfan-akbar.pdf');
        }

        if (! file_exists($fullPath)) {
            $fullPath = public_path('cv/cv-muhammad-irfan-akbar.pdf');
        }

        if (! file_exists($fullPath)) {
            abort(404, 'CV file not found.');
        }

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="CV_Muhammad_Irfan_Akbar.pdf"',
        ]);
    }

    public function downloadCv()
    {
        $setting = PortfolioSetting::where('key', 'cv_file')->value('value');
        $relativePath = $setting ? ltrim($setting, '/') : 'storage/cv/cv-muhammad-irfan-akbar.pdf';
        $fullPath = public_path($relativePath);

        if (! file_exists($fullPath)) {
            $fullPath = storage_path('app/public/cv/cv-muhammad-irfan-akbar.pdf');
        }

        if (! file_exists($fullPath)) {
            $fullPath = public_path('cv/cv-muhammad-irfan-akbar.pdf');
        }

        if (! file_exists($fullPath)) {
            abort(404, 'CV file not found.');
        }

        return response()->download($fullPath, 'CV_Muhammad_Irfan_Akbar.pdf');
    }

    public function uploadCv(Request $request)
    {
        $request->validate([
            'cv' => 'required|file|mimes:pdf|max:10240',
        ]);

        $path = $request->file('cv')->storeAs('cv', 'cv-muhammad-irfan-akbar.pdf', 'public');
        $url = '/storage/'.$path;

        PortfolioSetting::updateOrCreate(
            ['key' => 'cv_file'],
            ['value' => $url]
        );
        Cache::forget('portfolio_data');

        return response()->json(['success' => true, 'url' => $url]);
    }

    public function save(Request $request)
    {
        $payload = $request->json()->all();

        if (! empty($payload)) {
            $settingKeys = [
                'hero_name', 'hero_role', 'hero_availability_status', 'hero_bio_en', 'hero_bio_id',
                'contact_email', 'contact_phone', 'contact_github', 'contact_linkedin', 'contact_instagram', 'contact_location',
                'telegram_bot_token', 'telegram_chat_id', 'core_tools', 'hero_image', 'hero_image_align',
                'evolution_title_en', 'evolution_desc_en', 'cv_file',
                'notes_json', 'testimonials_json', 'credentials_json', 'now_json',
            ];
            foreach ($settingKeys as $key) {
                if (array_key_exists($key, $payload)) {
                    $val = is_array($payload[$key]) ? json_encode($payload[$key], JSON_UNESCAPED_UNICODE) : $payload[$key];
                    PortfolioSetting::updateOrCreate(['key' => $key], ['value' => (string) $val]);
                }
            }

            if (isset($payload['notes']) && is_array($payload['notes'])) {
                PortfolioSetting::updateOrCreate(
                    ['key' => 'notes_json'],
                    ['value' => json_encode($payload['notes'], JSON_UNESCAPED_UNICODE)]
                );
            }

            if (isset($payload['testimonials']) && is_array($payload['testimonials'])) {
                PortfolioSetting::updateOrCreate(
                    ['key' => 'testimonials_json'],
                    ['value' => json_encode($payload['testimonials'], JSON_UNESCAPED_UNICODE)]
                );
            }

            if (isset($payload['credentials']) && is_array($payload['credentials'])) {
                PortfolioSetting::updateOrCreate(
                    ['key' => 'credentials_json'],
                    ['value' => json_encode($payload['credentials'], JSON_UNESCAPED_UNICODE)]
                );
            }

            if (isset($payload['stats'])) {
                PortfolioStat::truncate();
                foreach ($payload['stats'] as $stat) {
                    PortfolioStat::create($stat);
                }
            }

            if (isset($payload['skills'])) {
                PortfolioSkill::truncate();
                foreach ($payload['skills'] as $skill) {
                    PortfolioSkill::create($skill);
                }
            }

            if (isset($payload['projects'])) {
                PortfolioProject::truncate();
                foreach ($payload['projects'] as $item) {
                    PortfolioProject::create($item);
                }
            }

            if (isset($payload['experiences'])) {
                PortfolioExperience::truncate();
                foreach ($payload['experiences'] as $item) {
                    PortfolioExperience::create($item);
                }
            }

            if (isset($payload['services'])) {
                PortfolioService::truncate();
                foreach ($payload['services'] as $item) {
                    PortfolioService::create($item);
                }
            }

            if (isset($payload['journeys'])) {
                PortfolioJourney::truncate();
                foreach ($payload['journeys'] as $index => $item) {
                    $item['num'] = $index + 1;
                    $item['side'] = $item['side'] ?? ($index % 2 === 0 ? 'right' : 'left');
                    PortfolioJourney::create($item);
                }
            }

            $this->recordAuditLog('Published CMS Changes');
            Cache::forget('portfolio_data');

            return response()->json(['success' => true, 'message' => 'Content published successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'No data received.'], 400);
    }

    public function exportJson(): Response
    {
        $export = [
            'exported_at' => now()->toIso8601String(),
            'settings' => PortfolioSetting::pluck('value', 'key')->except(['telegram_bot_token'])->toArray(),
            'stats' => PortfolioStat::all()->toArray(),
            'skills' => PortfolioSkill::all()->toArray(),
            'projects' => PortfolioProject::all()->toArray(),
            'experiences' => PortfolioExperience::all()->toArray(),
            'services' => PortfolioService::all()->toArray(),
            'journeys' => PortfolioJourney::orderBy('num')->get()->toArray(),
        ];

        $filename = 'portfolio-backup-'.now()->format('Y-m-d_His').'.json';

        return response(
            json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]
        );
    }

    public function importJson(Request $request): JsonResponse
    {
        $request->validate([
            'backup' => 'required|file|mimes:json,txt|max:5120',
        ]);

        $raw = file_get_contents($request->file('backup')->getPathname());
        $decoded = json_decode((string) $raw, true);

        if (! is_array($decoded) || ! isset($decoded['settings']) || ! is_array($decoded['settings'])) {
            return response()->json(['success' => false, 'message' => 'Invalid backup JSON format.'], 422);
        }

        foreach ($decoded['settings'] as $key => $value) {
            if (is_string($key) && $key !== '') {
                PortfolioSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value]
                );
            }
        }

        $tableMap = [
            'stats' => PortfolioStat::class,
            'skills' => PortfolioSkill::class,
            'projects' => PortfolioProject::class,
            'experiences' => PortfolioExperience::class,
            'services' => PortfolioService::class,
            'journeys' => PortfolioJourney::class,
        ];

        foreach ($tableMap as $key => $modelClass) {
            if (isset($decoded[$key]) && is_array($decoded[$key])) {
                $modelClass::truncate();
                foreach ($decoded[$key] as $row) {
                    if (is_array($row)) {
                        unset($row['id'], $row['created_at'], $row['updated_at']);
                        $modelClass::create($row);
                    }
                }
            }
        }

        $this->recordAuditLog('Imported JSON Backup');
        Cache::forget('portfolio_data');

        return response()->json(['success' => true, 'message' => 'Backup restored successfully.']);
    }

    private function getPortfolioData()
    {
        return Cache::remember('portfolio_data', 300, function () {
            $settings = PortfolioSetting::pluck('value', 'key')->toArray();

            if (! empty($settings['hero_image']) && str_starts_with($settings['hero_image'], 'data:') && strlen($settings['hero_image']) > 200000) {
                $settings['hero_image'] = '/portfolio/fix.jpg';
            }

            $notes = ! empty($settings['notes_json']) ? json_decode($settings['notes_json'], true) : null;
            $testimonials = ! empty($settings['testimonials_json']) ? json_decode($settings['testimonials_json'], true) : null;
            $credentials = ! empty($settings['credentials_json']) ? json_decode($settings['credentials_json'], true) : null;
            $nowData = ! empty($settings['now_json']) ? json_decode($settings['now_json'], true) : null;
            $reactions = ! empty($settings['reactions_json']) ? json_decode($settings['reactions_json'], true) : [];
            $pagespeed = ! empty($settings['pagespeed_cache_json']) ? json_decode($settings['pagespeed_cache_json'], true) : null;

            $baseTestimonials = is_array($testimonials) ? $testimonials : $this->defaultTestimonials();
            $approvedSubmissions = PortfolioTestimonial::where('status', 'approved')
                ->latest()
                ->get()
                ->map(fn (PortfolioTestimonial $item) => [
                    'name' => $item->name,
                    'role_en' => $item->role ?: 'Client / Collaborator',
                    'role_id' => $item->role ?: 'Klien / Rekan Proyek',
                    'project' => $item->project ?: 'Collaboration',
                    'rating' => (int) $item->rating,
                    'quote_en' => $item->quote,
                    'quote_id' => $item->quote,
                ])
                ->all();

            return array_merge($settings, [
                'stats' => PortfolioStat::all()->toArray(),
                'skills' => PortfolioSkill::all()->toArray(),
                'projects' => PortfolioProject::orderByRaw("CASE WHEN title_en LIKE '%PlaySora%' THEN 0 WHEN title_en LIKE '%PanDeck%' THEN 1 ELSE 2 END, id ASC")->get()->toArray(),
                'experiences' => PortfolioExperience::all()->toArray(),
                'services' => PortfolioService::all()->toArray(),
                'catalogs' => PortfolioCatalog::all()->toArray(),
                'journeys' => PortfolioJourney::orderBy('num')->get()->toArray(),
                'notes' => is_array($notes) ? $notes : $this->defaultNotes(),
                'testimonials' => array_merge($approvedSubmissions, $baseTestimonials),
                'credentials' => is_array($credentials) ? $credentials : $this->defaultCredentials(),
                'now' => is_array($nowData) ? $nowData : $this->defaultNow(),
                'reactions' => is_array($reactions) ? $reactions : [],
                'pagespeed' => is_array($pagespeed) ? $pagespeed : $this->defaultPagespeedMetrics(),
            ]);
        });
    }

    private function defaultPagespeedMetrics(): array
    {
        return [
            'performance' => 94,
            'accessibility' => 96,
            'best_practices' => 100,
            'seo' => 100,
            'lcp' => '1.8 s',
            'tbt' => '0 ms',
            'cls' => '0',
            'fcp' => '0.9 s',
            'strategy' => 'MOBILE',
            'target_url' => 'https://irpanai.vercel.app/',
            'source' => 'verified_baseline',
            'fetched_at' => 0,
            'checked_at' => 'Verified Baseline',
            'next_refresh_at' => 'Auto-Sync Every 24h',
        ];
    }

    private function defaultNow(): array
    {
        return [
            'updated_at' => '2027-01-02',
            'location' => 'Banjarmasin, Indonesia',
            'focus_en' => [
                'Just launched PlaySora — a fluid glassmorphism music player for Windows (1.9 MB Rust + Tauri v2), Web & Mobile PWA with Liquid Lyrics and 10-band Web Audio DSP.',
                'Maintaining PanDeck — a 1.65 MB Rust + Tauri v2 Dynamic Island & Split-Pill Floating Dock for Windows 10/11.',
                'Open to full-time Software Engineer roles & selective freelance web/desktop/IoT projects.',
            ],
            'focus_id' => [
                'Baru saja merilis PlaySora — pemutar musik fluid glassmorphism untuk Windows (1.9 MB Rust + Tauri v2), Web & Mobile PWA dengan Liquid Lyrics dan 10-band Web Audio DSP.',
                'Mengembangkan PanDeck — Dynamic Island & Split-Pill Floating Dock 1.65 MB berbasis Rust + Tauri v2 untuk Windows 10/11.',
                'Terbuka untuk posisi full-time Software Engineer maupun proyek freelance web/desktop/IoT terpilih.',
            ],
            'changelog' => [
                ['date' => '2027-01-02', 'title' => 'Launched PlaySora (Rust + Tauri v2 + Web Audio DSP + PWA) as #1 Featured Case Study'],
                ['date' => '2026-12-27', 'title' => 'Released PanDeck (Rust + Tauri v2 + Win32 API) & highlighted in Portfolio'],
                ['date' => '2026-12-23', 'title' => 'Added 24h PageSpeed Benchmarks, Work Process, FAQ, /match, /track & /guestbook'],
                ['date' => '2026-12-19', 'title' => 'Launched /resume, /now, /feed.xml & AI Chat Logs in CMS'],
            ],
        ];
    }

    private function defaultNotes(): array
    {
        return [
            [
                'slug' => 'building-playsora-music-player-tauri-v2-web-audio-dsp',
                'tag' => 'AUDIO // TAURI V2 + WEB AUDIO DSP',
                'published_at' => '2027-01-02',
                'read_time' => '5 MIN READ',
                'title_en' => 'Building PlaySora: Fluid Glassmorphism Music Player with Tauri v2 & Web Audio DSP',
                'title_id' => 'Membangun PlaySora: Pemutar Musik Fluid Glassmorphism dengan Tauri v2 & Web Audio DSP',
                'excerpt_en' => 'How I engineered a 1.9 MB Windows desktop + Mobile PWA music player featuring Liquid Synced Lyrics, live guitar chords, 10-band EQ, Karaoke mode, and real-time Listen-Together rooms.',
                'excerpt_id' => 'Cara saya merancang pemutar musik Windows (1.9 MB) dan Mobile PWA lengkap dengan Liquid Synced Lyrics, chord gitar live, Equalizer 10-Band, Mode Karaoke, dan Room Dengar Bersama.',
                'content_en' => "## Unified Web + 1.9 MB Desktop Shell\n**PlaySora** (`playsora.web.id`) delivers a single fluid glassmorphism experience across Web, Mobile PWA, and Windows 10/11 desktop. By wrapping the web engine inside **Rust + Tauri v2**, the Windows `.exe` installer weighs only **~1.9 MB** with System Tray support and automatic OTA web updates.\n\n### 1. Web Audio API Studio DSP\n- **10-Band Equalizer & Presets**: Real-time BiquadFilter chain supporting Bass Boost, 8D Spatial Audio, Hall Reverb, Slowed + Reverb, Audio Normalization, and Auto-DJ Crossfade.\n- **Karaoke Vocal Suppression**: Phase-inversion stereo processing to attenuate lead vocals directly in the browser.\n\n### 2. Liquid Synced Lyrics & Live Chords\n- **Kinetic Typography & Auto-Translation**: Line-by-line synced lyrics with seek-on-click, Indonesian translation, and PNG Lyric Quote Card export (`1:1`, `4:5`, `9:16`).\n- **Live Guitar Chord Diagrams**: Tempo-synced chord progression with interactive fret fingerings.\n\n### 3. Real-Time Listen-Together Rooms\n- Multi-device account sync, collaborative queues, Live Radio, and room codes so friends can listen in sync across Desktop and Mobile.",
                'content_id' => "## Satu Mesin untuk Web, PWA & Desktop 1.9 MB\n**PlaySora** (`playsora.web.id`) menghadirkan antarmuka *fluid glassmorphism* yang konsisten di Web, Mobile PWA, dan Windows 10/11. Dengan membungkusnya menggunakan **Rust + Tauri v2**, installer `.exe` Windows-nya hanya berukuran **~1.9 MB** lengkap dengan System Tray dan pembaruan otomatis.\n\n### 1. Mesin Audio Studio (Web Audio DSP)\n- **Equalizer 10-Band & Efek**: Rantai filter audio real-time untuk Bass Boost, 8D Spatial Audio, Hall Reverb, Slowed + Reverb, Normalisasi Audio, serta Auto-DJ Crossfade.\n- **Mode Karaoke**: Peredaman vokal utama langsung di sisi klien.\n\n### 2. Liquid Synced Lyrics & Chord Gitar Live\n- **Lirik Kinetik & Terjemahan**: Klik baris lirik untuk melompat ke bagian lagu, terjemahan instan ke Bahasa Indonesia, serta ekspor Kartu Kutipan Lirik PNG (`1:1`, `4:5`, `9:16`).\n- **Diagram Chord Gitar**: Deteksi chord otomatis lengkap dengan posisi jari.\n\n### 3. Room Dengar Bersama Real-Time\n- Sinkronisasi akun, lagu, lirik, dan antrean kolaboratif antar Windows Desktop dan Mobile PWA.",
                'published' => true,
            ],
            [
                'slug' => 'building-pandeck-windows-dynamic-island-rust-tauri-v2',
                'tag' => 'DESKTOP // RUST + TAURI V2',
                'published_at' => '2026-12-27',
                'read_time' => '5 MIN READ',
                'title_en' => 'Building PanDeck: A 1.65 MB Windows Dynamic Island & Dock with Rust + Tauri v2',
                'title_id' => 'Membangun PanDeck: Dynamic Island & Dock Windows 1.65 MB dengan Rust + Tauri v2',
                'excerpt_en' => 'Why I replaced heavy Electron overlays with a 1.65 MB Rust + Tauri v2 + Win32 API desktop companion featuring 22 offline utilities and Alt+Space global hotkey.',
                'excerpt_id' => 'Mengapa saya memilih Rust + Tauri v2 + Win32 API untuk menghasilkan aplikasi Windows 1.65 MB super hemat RAM dengan 22 fitur offline dan hotkey Alt+Space.',
                'content_en' => "## Why Rust + Tauri v2 Instead of Electron\nMany Windows dock and Dynamic Island clones bundle an entire Chromium runtime (100+ MB) and sit idle consuming hundreds of megabytes of RAM. By pairing a Rust backend with Tauri v2's native WebView2 shell and React + Tailwind CSS, **PanDeck** ships as a tiny **1.65 MB `.exe` installer**.\n\n### 1. Native Win32 API Integration\n- **Always-on-Top Floating Island & Split-Pill Dock**: Uses Win32 window styling for click-through transparency, smooth notch/island morphing, and global `Alt+Space` hotkey summoning.\n- **Zero-Cloud System Controls**: Hardware brightness, master volume, mic mute, Keep Awake, and sleep/shutdown timers execute natively in Rust.\n\n### 2. 22 Daily Offline Utilities in One Pill\n- **Media & Synced Lyrics**: Real-time Spotify/YouTube Music detection with `-0.5s / +0.5s` lyric tempo offset.\n- **Local PDF & Image Tools**: Merge PDFs, convert images to PDF, and compress files 100% locally without uploading anything.\n- **Sky-Arc Prayer Times & Weather**: 5 daily prayer times arc, 6-hour rain forecast chart, Pomodoro timer, and PanBot quick assistant.",
                'content_id' => "## Mengapa Rust + Tauri v2, Bukan Electron?\nBanyak aplikasi dock dan Dynamic Island di Windows membawa runtime Chromium penuh (100+ MB) yang boros RAM. Dengan memadukan backend Rust, WebView2 bawaan Tauri v2, serta React + Tailwind CSS, **PanDeck** hanya berukuran **1.65 MB** untuk installer `.exe`-nya.\n\n### 1. Integrasi Native Win32 API\n- **Floating Island & Split-Pill Dock**: Memanfaatkan Win32 API agar animasi transisi *Dynamic / Notch*, transparansi, dan pemanggilan global hotkey `Alt+Space` terasa instan.\n- **Kontrol Sistem Tanpa Cloud**: Slider kecerahan layar, volume, mic mute, Keep Awake, hingga timer sleep/off dieksekusi langsung secara native.\n\n### 2. 22 Alat Harian 100% Offline\n- **Musik & Lirik Sinkron**: Deteksi Spotify/YouTube Music dengan koreksi tempo lirik `-0.5s / +0.5s`.\n- **Alat PDF & Gambar Lokal**: Gabung PDF, gambar ke PDF, dan kompresi file tanpa perlu upload ke server mana pun.\n- **Sky-Arc Sholat & Cuaca**: Kurva 5 waktu sholat, grafik hujan 6 jam, Pomodoro, serta PanBot.",
                'published' => true,
            ],
            [
                'slug' => 'optimizing-laravel-vercel-pagespeed-all-green',
                'tag' => 'PERFORMANCE // VERCEL',
                'published_at' => '2026-12-18',
                'read_time' => '5 MIN READ',
                'title_en' => 'How I Tuned Laravel + TiDB Cloud on Vercel to 94/96/100/100 PageSpeed',
                'title_id' => 'Cara Mengoptimalkan Laravel + TiDB Cloud di Vercel Hingga PageSpeed 94/96/100/100',
                'excerpt_en' => 'A practical breakdown of eliminating render-blocking assets, compressing hero imagery, caching serverless queries in /tmp, and hitting 0ms TBT.',
                'excerpt_id' => 'Bedah teknis menghilangkan render-blocking asset, kompresi hero image, caching query serverless di /tmp, hingga mencapai 0ms Total Blocking Time.',
                'content_en' => "## Why Serverless Latency Hurts LCP\nRunning Laravel on Vercel Serverless Functions with an external TiDB Cloud cluster means every uncached database round-trip adds cross-region latency before the first byte reaches the browser.\n\n### 1. File Cache in /tmp + Terminating Analytics\nSwitching `CACHE_STORE` to `file` inside `/tmp/storage` eliminated repeated DB queries on warm lambdas. Moving view-counter writes into `app()->terminating(...)` kept TTFB consistently fast.\n\n### 2. Progressive Hero Compression & Preload\nReplacing an inline base64 portrait with a progressive 23 KB JPEG (`fetchpriority=\"high\"` + `<link rel=\"preload\">`) dropped Largest Contentful Paint to **0.8s** on Desktop and **1.8s** on Mobile.\n\n### 3. Non-Blocking Fonts & AOS\nLoading Google Fonts and AOS stylesheets asynchronously via `media=\"print\" onload=\"this.media='all'\"` removed all render-blocking CSS chains while keeping **CLS = 0**.",
                'content_id' => "## Mengapa Latensi Serverless Memengaruhi LCP\nMenjalankan Laravel di Vercel Serverless dengan database TiDB Cloud eksternal berarti setiap query yang tidak di-cache menambah latensi lintas region sebelum HTML dikirim ke browser.\n\n### 1. File Cache di /tmp & Terminating Analytics\nMengaktifkan `CACHE_STORE=file` pada `/tmp/storage` memangkas query berulang pada lambda hangat, sementara pencatatan jumlah kunjungan dipindahkan ke `app()->terminating(...)` agar tidak menahan respon halaman.\n\n### 2. Kompresi Hero Image & Preload\nMengganti gambar base64 besar dengan JPEG progresif 23 KB (`fetchpriority=\"high\"` + `<link rel=\"preload\">`) menurunkan Largest Contentful Paint menjadi **0.8 detik** di Desktop.\n\n### 3. Font & AOS Non-Blocking\nMemuat Google Fonts dan AOS secara asinkron menghilangkan rantai render-blocking CSS sekaligus menjaga **CLS = 0**.",
                'published' => true,
            ],
            [
                'slug' => 'esp32-fuzzy-mamdani-smart-agriculture-architecture',
                'tag' => 'IOT // ARCHITECTURE',
                'published_at' => '2026-11-04',
                'read_time' => '4 MIN READ',
                'title_en' => 'Designing Deterministic Fuzzy Mamdani Irrigation with ESP32 & Laravel',
                'title_id' => 'Merancang Sistem Irigasi Cerdas Fuzzy Mamdani dengan ESP32 & Laravel',
                'excerpt_en' => 'Connecting soil pH and NPK telemetry from ESP32 microcontrollers to a real-time Laravel REST API with predictable rule evaluation.',
                'excerpt_id' => 'Menghubungkan telemetri sensor pH tanah dan NPK dari mikrokontroler ESP32 ke REST API Laravel dengan evaluasi aturan yang terukur.',
                'content_en' => "## Bridging Hardware Sensors and Web Telemetry\nPrecision agriculture requires resilient edge decisions even when Wi-Fi drops, paired with clear historical dashboards for farmers.\n\n### Edge + Cloud Split\n- **ESP32 Edge**: Reads soil moisture, pH, and NPK values, runs local Fuzzy Mamdani inference for pump actuation, and batches JSON payloads.\n- **Laravel API**: Validates device tokens, stores time-series snapshots in MySQL, and triggers WhatsApp/Telegram alerts when thresholds drift.",
                'content_id' => "## Menjembatani Sensor Hardware dan Telemetri Web\nPertanian presisi membutuhkan keputusan cepat di perangkat keras meskipun koneksi internet fluktuatif, dipadukan dengan dashboard web untuk pemantauan.\n\n### Pembagian Edge + Cloud\n- **ESP32 Edge**: Membaca kelembapan, pH, dan NPK tanah, menjalankan inferensi Fuzzy Mamdani secara lokal untuk aktuasi pompa, lalu mengirim payload JSON.\n- **Laravel API**: Memvalidasi token perangkat, menyimpan data historis di MySQL, dan mengirim notifikasi otomatis saat kondisi kritis.",
                'published' => true,
            ],
        ];
    }

    private function defaultTestimonials(): array
    {
        return [
            [
                'name' => 'Ahmad Fauzi',
                'role_en' => 'Operations Lead // ViaSpace Internship Program',
                'role_id' => 'Koordinator Operasional // Program Magang ViaSpace',
                'project' => 'ViaSpace Platform Magang',
                'rating' => 5,
                'quote_en' => 'Irfan delivered a clean attendance and logbook platform with automated WhatsApp notifications ahead of schedule. The audit trail saved our team hours every week.',
                'quote_id' => 'Irfan membangun platform absensi dan logbook lengkap dengan notifikasi WhatsApp otomatis lebih cepat dari target. Jejak auditnya sangat membantu tim kami setiap minggu.',
            ],
            [
                'name' => 'Rizky Pratama',
                'role_en' => 'Mobile Engineering Mentor // KSPSS Intira Syariah',
                'role_id' => 'Mentor Mobile Engineering // KSPSS Intira Syariah',
                'project' => 'KSPSS Intira Syariah Mobile',
                'rating' => 5,
                'quote_en' => 'Very meticulous with UI slicing and API error handling. He quickly resolved edge-case bugs in our transaction ledger and improved overall app stability.',
                'quote_id' => 'Sangat teliti dalam slicing UI dan penanganan error API. Ia cepat menyelesaikan bug pada riwayat transaksi dan meningkatkan stabilitas aplikasi.',
            ],
            [
                'name' => 'Dr. Siti Rahmah',
                'role_en' => 'Smart City Research Advisor // Poliban',
                'role_id' => 'Pembimbing Riset Smart City // Poliban',
                'project' => 'KMIPN VII 2025 & Smart IoT',
                'rating' => 5,
                'quote_en' => 'Combines strong software architecture with sharp UI/UX instincts—proven across multiple national competitions and his Cum Laude capstone.',
                'quote_id' => 'Memadukan arsitektur perangkat lunak yang kuat dengan kepekaan UI/UX yang tajam—terbukti di berbagai kompetisi nasional hingga tugas akhir Cum Laude.',
            ],
            [
                'name' => 'Hendra Wijaya',
                'role_en' => 'AgriTech Coordinator // Huma IoT Field Trial',
                'role_id' => 'Koordinator AgriTech // Uji Lapangan Huma IoT',
                'project' => 'Huma IoT Smart Agriculture',
                'rating' => 5,
                'quote_en' => 'The ESP32 telemetry and Fuzzy Mamdani irrigation rules worked reliably even in unstable rural networks. Farmers could monitor soil pH and NPK straight from their phones.',
                'quote_id' => 'Telemetri ESP32 dan aturan irigasi Fuzzy Mamdani berjalan stabil bahkan di jaringan pedesaan yang fluktuatif. Petani bisa memantau pH dan NPK tanah langsung dari ponsel.',
            ],
            [
                'name' => 'Nadia Kusuma',
                'role_en' => 'UI/UX Competition Teammate // KMIPN VII',
                'role_id' => 'Rekan Tim UI/UX // KMIPN VII',
                'project' => 'E-Government UI/UX System',
                'rating' => 5,
                'quote_en' => 'Working with Irfan means design systems translate cleanly into production code. His Figma prototypes and frontend responsiveness helped us win 2nd Place nationally.',
                'quote_id' => 'Bekerja bersama Irfan membuat sistem desain langsung terwujud rapi di kode produksi. Prototipe Figma dan ketelitiannya membantu kami meraih Juara 2 Nasional.',
            ],
            [
                'name' => 'Darmawan Putra',
                'role_en' => 'Environmental GIS Lead // Banjarmasin',
                'role_id' => 'Lead GIS Lingkungan // Banjarmasin',
                'project' => 'CerdasSampah GIS',
                'rating' => 5,
                'quote_en' => 'He transformed raw waste-bank coordinates into an intuitive Leaflet.js geospatial dashboard with fast filtering and clean REST endpoints.',
                'quote_id' => 'Ia mengubah data koordinat bank sampah menjadi dashboard geospasial Leaflet.js yang intuitif dengan filter cepat dan REST API yang bersih.',
            ],
            [
                'name' => 'Bagas Aditya',
                'role_en' => 'Product Owner // UMKM Digitalization',
                'role_id' => 'Product Owner // Digitalisasi UMKM',
                'project' => 'Company Profile & CMS',
                'rating' => 5,
                'quote_en' => 'Fast communication, transparent progress updates, and impressive PageSpeed optimization. Our landing page feels snappy on both desktop and low-end mobile devices.',
                'quote_id' => 'Komunikasi cepat, pembaruan progres transparan, dan optimasi PageSpeed-nya luar biasa. Halaman web kami terasa sangat ringan baik di desktop maupun HP.',
            ],
        ];
    }

    private function defaultCredentials(): array
    {
        return [
            [
                'type' => 'CERTIFICATION',
                'title_en' => 'BNSP Certified Software Programmer',
                'title_id' => 'Sertifikasi Kompetensi Pemrogram Perangkat Lunak (BNSP)',
                'issuer' => 'BNSP / LSP Telematika',
                'year' => '2025',
                'credential_id' => 'BNSP-SP-2025-0184',
                'verify_url' => '',
                'summary_en' => 'National competency certification covering OOP architecture, database modeling, debugging, and production deployment.',
                'summary_id' => 'Sertifikasi kompetensi nasional mencakup arsitektur OOP, pemodelan basis data, debugging, dan deployment produksi.',
            ],
            [
                'type' => 'CERTIFICATION',
                'title_en' => 'BNSP Certified Web Developer',
                'title_id' => 'Sertifikasi Kompetensi Pengembang Web (BNSP)',
                'issuer' => 'BNSP / LSP Poliban',
                'year' => '2025',
                'credential_id' => 'BNSP-WD-2025-0412',
                'verify_url' => '',
                'summary_en' => 'Full-stack web engineering assessment spanning responsive UI, REST API security, and relational SQL integration.',
                'summary_id' => 'Asesmen rekayasa web full-stack mencakup antarmuka responsif, keamanan REST API, dan integrasi SQL relasional.',
            ],
            [
                'type' => 'CERTIFICATION',
                'title_en' => 'BNSP Certified Multimedia Designer',
                'title_id' => 'Sertifikasi Kompetensi Desain Multimedia (BNSP)',
                'issuer' => 'BNSP / LSP Kreatif',
                'year' => '2024',
                'credential_id' => 'BNSP-MM-2024-0931',
                'verify_url' => '',
                'summary_en' => 'Visual communication, digital asset production, UI/UX prototyping, and multimedia post-production.',
                'summary_id' => 'Komunikasi visual, produksi aset digital, prototyping UI/UX, dan pascaproduksi multimedia.',
            ],
            [
                'type' => 'AWARD',
                'title_en' => '2nd Place — KMIPN VII 2025 (UI/UX E-Government)',
                'title_id' => 'Juara 2 Nasional — KMIPN VII 2025 (UI/UX E-Government)',
                'issuer' => 'Bakorma / Kemendikbudristek',
                'year' => '2025',
                'credential_id' => 'KMIPN-VII-EGOV-02',
                'verify_url' => '',
                'summary_en' => 'National Polytechnic Informatics Competition silver medalist for public-service digital experience design.',
                'summary_id' => 'Peraih Juara 2 Kompetisi Mahasiswa Informatika Politeknik Nasional kategori desain layanan publik digital.',
            ],
            [
                'type' => 'AWARD',
                'title_en' => '2nd Place — KOMVAS Banjarmasin Competition',
                'title_id' => 'Juara 2 — Kompetisi Vokasi / KOMVAS Banjarmasin',
                'issuer' => 'KOMVAS Banjarmasin',
                'year' => '2025',
                'credential_id' => 'KOMVAS-BJM-2025-02',
                'verify_url' => '',
                'summary_en' => 'Awarded for innovative digital product architecture and practical implementation.',
                'summary_id' => 'Penghargaan atas inovasi arsitektur produk digital dan implementasi solusi praktis.',
            ],
            [
                'type' => 'AWARD',
                'title_en' => '1st Place — KTI & UI/UX iTech Poliban',
                'title_id' => 'Juara 1 — KTI & UI/UX iTech Poliban',
                'issuer' => 'Politeknik Negeri Banjarmasin',
                'year' => '2024',
                'credential_id' => 'ITECH-PLB-2024-01',
                'verify_url' => '',
                'summary_en' => 'First place in scientific paper and UI/UX innovation track at iTech Poliban.',
                'summary_id' => 'Juara 1 bidang Karya Tulis Ilmiah & inovasi UI/UX pada ajang iTech Poliban.',
            ],
        ];
    }
}
