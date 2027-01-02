<?php

namespace App\Http\Controllers;

use App\Models\AiChatLog;
use App\Models\PortfolioCatalog;
use App\Models\PortfolioExperience;
use App\Models\PortfolioJourney;
use App\Models\PortfolioProject;
use App\Models\PortfolioService;
use App\Models\PortfolioSetting;
use App\Models\PortfolioSkill;
use App\Models\PortfolioStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class AiChatController extends Controller
{
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'lang' => 'nullable|string|in:en,id',
        ]);

        $startedAt = microtime(true);
        $userMessage = trim($validated['message']);
        $preferredLang = $validated['lang'] ?? 'id';
        $result = $this->generateReply($userMessage, $preferredLang);

        $logId = $this->recordChatLog($request, $userMessage, $result['reply'], $result['lang'], $result['source'], $startedAt);
        $this->notifyTelegramHiringIntent($userMessage, $result['reply']);

        return response()->json([
            'success' => true,
            'reply' => $result['reply'],
            'lang' => $result['lang'],
            'source' => $result['source'],
            'log_id' => $logId,
        ]);
    }

    /**
     * Generate a portfolio AI reply (shared by web chat and Telegram bot).
     *
     * @return array{reply: string, lang: string, source: string}
     */
    public function generateReply(string $userMessage, string $preferredLang = 'id'): array
    {
        $detectedLang = $this->detectLanguage($userMessage, $preferredLang);
        $context = $this->buildPortfolioContext();

        try {
            $count = (int) (PortfolioSetting::where('key', 'analytics_ai_chats')->value('value') ?? 0);
            PortfolioSetting::updateOrCreate(
                ['key' => 'analytics_ai_chats'],
                ['value' => (string) ($count + 1)]
            );
        } catch (\Throwable $e) {
            // Non-blocking analytics increment
        }

        $apiKey = env('GEMINI_API_KEY');
        if (! empty($apiKey)) {
            $aiReply = $this->askGemini($apiKey, $userMessage, $detectedLang, $context);
            if ($aiReply !== null) {
                return [
                    'reply' => $aiReply,
                    'lang' => $detectedLang,
                    'source' => 'gemini',
                ];
            }
        }

        return [
            'reply' => $this->localFallbackReply($userMessage, $detectedLang, $context),
            'lang' => $detectedLang,
            'source' => 'local',
        ];
    }

    private function notifyTelegramHiringIntent(string $userMessage, string $botReply): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        if (! preg_match('/\b(hire|hiring|jasa|harga|price|budget|proyek|project|freelance|kontak|contact|kerjasama|collaborat|order|buatkan)\b/iu', $userMessage)) {
            return;
        }

        try {
            $token = env('TELEGRAM_BOT_TOKEN') ?: PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
            $chatId = env('TELEGRAM_CHAT_ID') ?: PortfolioSetting::where('key', 'telegram_chat_id')->value('value');

            if (empty($token) || empty($chatId)) {
                return;
            }

            $text = "🤖 <b>AI Chat Hiring / Project Intent</b>\n\n"
                .'💬 <b>Visitor asked:</b> '.e($userMessage)."\n\n"
                .'⚡ <b>Bot replied:</b> '.e(mb_substr($botReply, 0, 260));

            Http::timeout(3)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);
        } catch (\Throwable $e) {
            // Non-blocking alert
        }
    }

    private function recordChatLog(
        Request $request,
        string $userMessage,
        string $botReply,
        string $lang,
        string $source,
        float $startedAt
    ): ?int {
        try {
            $ip = (string) ($request->ip() ?: 'unknown');
            $visitorHash = substr(hash('sha256', $ip.'|'.config('app.key')), 0, 16);
            $elapsedMs = (int) round((microtime(true) - $startedAt) * 1000);

            $log = AiChatLog::create([
                'visitor_hash' => $visitorHash,
                'user_message' => $userMessage,
                'bot_reply' => $botReply,
                'lang' => $lang,
                'source' => $source,
                'response_ms' => max(1, $elapsedMs),
            ]);

            return $log->id;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function destroyLog(int $id): JsonResponse
    {
        $log = AiChatLog::findOrFail($id);
        $log->delete();

        return response()->json(['success' => true]);
    }

    public function clearLogs(): JsonResponse
    {
        AiChatLog::truncate();

        return response()->json(['success' => true]);
    }

    public function exportLogs(): Response
    {
        $logs = AiChatLog::latest()->get();
        $csv = "id,created_at,visitor_hash,lang,source,response_ms,user_message,bot_reply\n";

        foreach ($logs as $log) {
            $escape = fn (?string $v) => '"'.str_replace('"', '""', (string) $v).'"';
            $csv .= implode(',', [
                $log->id,
                $escape($log->created_at?->toIso8601String()),
                $escape($log->visitor_hash),
                $escape($log->lang),
                $escape($log->source),
                (int) $log->response_ms,
                $escape($log->user_message),
                $escape($log->bot_reply),
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="ai-chat-logs-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    private function detectLanguage(string $text, string $fallback): string
    {
        $q = mb_strtolower($text);

        $idSignals = preg_match_all('/\b(apa|siapa|bagaimana|gimana|dimana|kapan|berapa|kenapa|bisa|buat|proyek|keahlian|pengalaman|pendidikan|kuliah|lomba|juara|sertifikat|sertifikasi|layanan|jasa|kontak|hubungi|unduh|tentang|saya|kamu|dia|nya|yang|dan|atau|di|dari|untuk)\b/u', $q);
        $enSignals = preg_match_all('/\b(what|who|how|where|when|why|can|could|projects?|skills?|experience|education|awards?|certifications?|services?|contact|hire|download|about|you|his|her|the|and|or|in|from|for|built|tech|stack)\b/u', $q);

        if ($idSignals > $enSignals) {
            return 'id';
        }
        if ($enSignals > $idSignals) {
            return 'en';
        }

        return $fallback;
    }

    private function buildPortfolioContext(): array
    {
        $settings = PortfolioSetting::pluck('value', 'key')->toArray();

        return [
            'name' => $settings['hero_name'] ?? 'Muhammad Irfan Akbar',
            'role' => $settings['hero_role'] ?? 'Full-Stack Web Developer & Software Engineer',
            'available' => ($settings['hero_availability_status'] ?? '1') === '1',
            'bio_en' => $settings['hero_bio_en'] ?? '',
            'bio_id' => $settings['hero_bio_id'] ?? '',
            'email' => $settings['contact_email'] ?? 'muhammad.irfnak@gmail.com',
            'core_tools' => $settings['core_tools'] ?? '',
            'stats' => PortfolioStat::all()->toArray(),
            'skills' => PortfolioSkill::all()->toArray(),
            'projects' => PortfolioProject::all()->toArray(),
            'experiences' => PortfolioExperience::all()->toArray(),
            'services' => PortfolioService::all()->toArray(),
            'catalogs' => PortfolioCatalog::all()->toArray(),
            'journeys' => PortfolioJourney::orderBy('num')->get()->toArray(),
        ];
    }

    private function askGemini(string $apiKey, string $question, string $lang, array $context): ?string
    {
        $langInstruction = $lang === 'en'
            ? 'Reply in clear, friendly, concise English.'
            : 'Jawab dalam Bahasa Indonesia yang ramah, jelas, dan ringkas.';

        $compactContext = json_encode([
            'name' => $context['name'],
            'role' => $context['role'],
            'location' => 'Banjarmasin, South Kalimantan, Indonesia',
            'available' => $context['available'],
            'bio_en' => $context['bio_en'],
            'bio_id' => $context['bio_id'],
            'email' => $context['email'],
            'core_tools' => $context['core_tools'],
            'stats' => $context['stats'],
            'skills' => array_map(fn ($s) => ['title' => $s['title_en'], 'items' => $s['items_en']], $context['skills']),
            'projects' => array_map(fn ($p) => ['title' => $p['title_en'], 'category' => $p['category'], 'year' => $p['year'], 'tags' => $p['tags'], 'desc' => $p['description_en']], $context['projects']),
            'experiences' => array_map(fn ($e) => ['role' => $e['role_en'], 'company' => $e['company'], 'duration' => $e['duration'], 'desc' => $e['description_en']], $context['experiences']),
            'certifications' => array_map(fn ($c) => ['title' => $c['title_en'], 'authority' => $c['authority'], 'year' => $c['year']], $context['services']),
            'services_offered' => array_map(fn ($c) => ['title' => $c['title_en'], 'desc' => $c['description_en']], $context['catalogs']),
            'journeys' => array_map(fn ($j) => ['year' => $j['year'], 'title' => $j['title_en'], 'desc' => $j['desc_en']], $context['journeys']),
        ], JSON_UNESCAPED_UNICODE);

        $systemPrompt = "You are the official AI Portfolio Assistant for {$context['name']}. Answer visitor/recruiter questions strictly based on the verified portfolio data below. Do not invent facts. {$langInstruction} Keep answers concise (2-5 sentences or neat bullet points).\n\nDATA:\n{$compactContext}";

        try {
            $response = Http::timeout(12)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
                [
                    'system_instruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [['text' => $question]],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'maxOutputTokens' => 450,
                    ],
                ]
            );

            if ($response->successful()) {
                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    private function localFallbackReply(string $question, string $lang, array $context): string
    {
        $q = mb_strtolower($question);
        $isEn = $lang === 'en';

        if (preg_match('/(layanan|service|jasa|offer|tawar|bisa buat|bikin web|bikin app|freelance)/', $q)) {
            $catalogs = collect($context['catalogs'])->map(function ($c) use ($isEn) {
                $title = $isEn ? $c['title_en'] : ($c['title_id'] ?? $c['title_en']);
                $desc = $isEn ? $c['description_en'] : ($c['description_id'] ?? $c['description_en']);

                return "• {$title}: {$desc}";
            })->implode("\n");

            return $isEn
                ? "Services offered by {$context['name']}:\n{$catalogs}"
                : "Layanan yang ditawarkan {$context['name']}:\n{$catalogs}";
        }

        if (preg_match('/(journey|perjalanan|timeline|sejarah|riwayat)/', $q)) {
            $journey = collect($context['journeys'])->map(function ($j) use ($isEn) {
                $title = $isEn ? $j['title_en'] : ($j['title_id'] ?? $j['title_en']);

                return "• {$j['year']} — {$title}";
            })->implode("\n");

            return $isEn
                ? "Career & education milestones:\n{$journey}\n\nVisit /journey for the interactive timeline."
                : "Tonggak perjalanan pendidikan & karier Irfan:\n{$journey}\n\nKunjungi halaman /journey untuk melihat timeline interaktifnya.";
        }

        if (preg_match('/(proyek|project|karya|portofolio|portfolio|huma|cerdassampah|viaspace|intira|aplikasi)/', $q)) {
            $list = collect($context['projects'])->map(function ($p) use ($isEn) {
                $desc = $isEn ? $p['description_en'] : ($p['description_id'] ?? $p['description_en']);

                return "• {$p['title_en']} ({$p['year']}) [{$p['tags']}]\n  {$desc}";
            })->implode("\n");

            return $isEn
                ? "Here are Irfan's featured projects:\n{$list}"
                : "Berikut proyek unggulan yang pernah dibuat Irfan:\n{$list}";
        }

        if (preg_match('/(skill|keahlian|tech|stack|bahasa|framework|laravel|react|flutter|python|iot|esp32|figma|tool)/', $q)) {
            $skills = collect($context['skills'])->map(function ($s) use ($isEn) {
                $title = $isEn ? $s['title_en'] : ($s['title_id'] ?? $s['title_en']);
                $items = $isEn ? $s['items_en'] : ($s['items_id'] ?? $s['items_en']);

                return "• {$title}: {$items}";
            })->implode("\n");

            return $isEn
                ? "Core technical skills:\n{$skills}\n\nMain tools: {$context['core_tools']}"
                : "Keahlian teknis utama Irfan:\n{$skills}\n\nTools utama: {$context['core_tools']}";
        }

        if (preg_match('/(sertifikat|sertifikasi|bnsp|lsp|kkni|akreditasi)/', $q)) {
            $certs = collect($context['services'])->map(function ($c) use ($isEn) {
                $title = $isEn ? $c['title_en'] : ($c['title_id'] ?? $c['title_en']);

                return "• {$title} ({$c['authority']}, {$c['year']})";
            })->implode("\n");

            return $isEn
                ? "Official national certifications:\n{$certs}"
                : "Sertifikasi resmi berstandar nasional yang dimiliki Irfan:\n{$certs}";
        }

        if (preg_match('/(kuliah|pendidikan|education|ipk|gpa|cum laude|poliban|smk|lomba|juara|award|prestasi|kmipn|komvas|itech)/', $q)) {
            return $isEn
                ? "Irfan graduated Cum Laude (GPA 3.90/4.00) in D4 Smart City Information Systems at Politeknik Negeri Banjarmasin (after graduating in Multimedia from SMKN 2 Banjarmasin).\n\nNational competition awards:\n• 2nd Place KMIPN VII 2025 (UI/UX E-Gov)\n• 2nd Place KOMVAS Banjarmasin\n• 1st Place KTI & UI/UX iTech Poliban"
                : "Irfan lulusan Cum Laude (IPK 3.90/4.00) D4 Sistem Informasi Kota Cerdas di Politeknik Negeri Banjarmasin (sebelumnya SMKN 2 Banjarmasin).\n\nPrestasi lomba nasional:\n• Juara 2 KMIPN VII 2025 (UI/UX E-Gov)\n• Juara 2 KOMVAS Banjarmasin\n• Juara 1 KTI & UI/UX iTech Poliban";
        }

        if (preg_match('/(kerja|pengalaman|experience|magang|intern|via digital|lensa|organisasi)/', $q)) {
            $exp = collect($context['experiences'])->map(function ($e) use ($isEn) {
                $role = $isEn ? $e['role_en'] : ($e['role_id'] ?? $e['role_en']);

                return "• {$role} — {$e['company']} ({$e['duration']})";
            })->implode("\n");

            return $isEn
                ? "Professional & organizational experience:\n{$exp}"
                : "Pengalaman kerja dan organisasi Irfan:\n{$exp}";
        }

        if (preg_match('/(kontak|contact|email|hubungi|hire|cv|resume|unduh|download|alamat|lokasi|banjarmasin)/', $q)) {
            return $isEn
                ? "You can reach {$context['name']} (based in Banjarmasin, Indonesia) via email at {$context['email']}, submit the Contact form on the homepage, or download his PDF CV at /download-cv."
                : "Anda dapat menghubungi {$context['name']} (berdomisili di Banjarmasin, Indonesia) melalui email di {$context['email']}, mengisi formulir Kontak di halaman utama, atau mengunduh CV PDF di /download-cv.";
        }

        if (preg_match('/(siapa|who|about|tentang|profil|profile|kenal|biodata|halo|hai|hello|hi)/', $q)) {
            $bio = $isEn ? $context['bio_en'] : $context['bio_id'];
            $status = $context['available']
                ? ($isEn ? 'Currently available for freelance & full-time opportunities.' : 'Saat ini tersedia untuk proyek freelance maupun full-time.')
                : ($isEn ? 'Currently busy with ongoing projects.' : 'Saat ini sedang fokus pada proyek berjalan.');

            return "{$context['name']} — {$context['role']}.\n\n{$bio}\n\n{$status}";
        }

        return $isEn
            ? "I'm {$context['name']}'s bilingual AI assistant! Ask me about:\n• Profile & availability\n• Featured projects (Huma IoT, CerdasSampah, ViaSpace, KSPSS Intira)\n• Tech stack & services\n• Work experience & career journey\n• Education (GPA 3.90), awards & BNSP certs\n• Contact & PDF CV"
            : "Saya asisten AI portofolio {$context['name']} (mendukung Bahasa Indonesia & English)! Anda dapat menanyakan tentang:\n• Profil & ketersediaan kerja\n• Proyek unggulan (Huma IoT, CerdasSampah, ViaSpace, KSPSS Intira)\n• Keahlian teknis & layanan jasa\n• Pengalaman kerja & perjalanan karier\n• Pendidikan (IPK 3.90), prestasi lomba & sertifikasi BNSP\n• Kontak & unduh CV PDF";
    }

    public function matchmaker(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => 'required|string|min:10|max:3000',
            'lang' => 'nullable|string|in:en,id',
        ]);

        $queryText = trim($validated['query']);
        $lang = $validated['lang'] ?? $this->detectLanguage($queryText, 'en');
        $context = $this->buildPortfolioContext();

        $allKeywords = [
            'laravel', 'php', 'mysql', 'sql', 'tidb', 'react', 'javascript', 'js', 'typescript', 'tailwind', 'css', 'html',
            'rust', 'tauri', 'win32', 'desktop', 'windows', 'pandeck', 'playsora', 'pwa', 'audio', 'dsp',
            'flutter', 'dart', 'mobile', 'android', 'python', 'flask', 'iot', 'esp32', 'fuzzy', 'mamdani',
            'rest', 'api', 'figma', 'ui', 'ux', 'design', 'git', 'github', 'vercel', 'ai', 'whatsapp', 'telegram',
            'fullstack', 'full-stack', 'backend', 'frontend', 'web', 'gis', 'leaflet', 'bnsp', 'cum laude',
        ];

        $lower = mb_strtolower($queryText);
        $matched = [];
        foreach ($allKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                $matched[] = strtoupper($kw);
            }
        }
        $matched = array_values(array_unique($matched));

        // Match projects by tag/title/description overlap
        $relevantProjects = collect($context['projects'])->map(function ($p) use ($lower) {
            $haystack = mb_strtolower(($p['title_en'] ?? '').' '.($p['category'] ?? '').' '.($p['tags'] ?? '').' '.($p['description_en'] ?? ''));
            $score = 0;
            foreach (preg_split('/[\s,;\/]+/', $lower) ?: [] as $word) {
                if (strlen($word) >= 3 && str_contains($haystack, $word)) {
                    $score++;
                }
            }

            return ['project' => $p, 'score' => $score];
        })->sortByDesc('score')->take(3)->values()->map(fn ($item) => [
            'id' => $item['project']['id'] ?? null,
            'title' => $item['project']['title_en'] ?? 'Project',
            'category' => $item['project']['category'] ?? 'PROJECT',
            'tags' => $item['project']['tags'] ?? '',
            'url' => ! empty($item['project']['id']) ? route('projects.show', $item['project']['id']) : '/#portfolio',
        ])->all();

        $baseScore = 76 + min(21, count($matched) * 4);
        if (count($matched) === 0) {
            $baseScore = 72;
        }
        $score = min(98, $baseScore);

        $verdict = $score >= 90
            ? ($lang === 'id' ? 'SANGAT COCOK // HIGH FIT' : 'STRONG MATCH // HIGH FIT')
            : ($score >= 80
                ? ($lang === 'id' ? 'COCOK // SOLID FIT' : 'GREAT FIT // RECOMMENDED')
                : ($lang === 'id' ? 'RELEVAN // ADAPTABLE' : 'GOOD FIT // ADAPTABLE'));

        $summaryEn = count($matched) > 0
            ? 'Strong alignment detected across '.implode(', ', array_slice($matched, 0, 6)).". {$context['name']} combines BNSP-certified Web & Software Engineering with production Laravel, Flutter, and IoT delivery."
            : "{$context['name']} brings end-to-end Full-Stack Web, Mobile, and UI/UX engineering experience (GPA 3.90 Cum Laude, 3x BNSP certified) ready to adapt to your architecture.";

        $summaryId = count($matched) > 0
            ? 'Kecocokan kuat terdeteksi pada '.implode(', ', array_slice($matched, 0, 6)).". {$context['name']} memadukan sertifikasi BNSP Web & Software Programmer dengan pengalaman produksi Laravel, Flutter, dan IoT."
            : "{$context['name']} memiliki rekam jejak Full-Stack Web, Mobile, dan UI/UX (IPK 3.90 Cum Laude, 3x sertifikasi BNSP) yang siap beradaptasi dengan kebutuhan tim Anda.";

        $apiKey = env('GEMINI_API_KEY');
        $source = 'local';
        if (! empty($apiKey) && ! app()->runningUnitTests()) {
            try {
                $prompt = "You are a technical recruiter evaluator for {$context['name']}. Given this job/project requirement:\n\"{$queryText}\"\n\nReturn ONLY raw JSON with keys: score (int 70-98), summary_en (2 sentences), summary_id (2 sentences).";
                $resp = Http::timeout(6)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                    ['contents' => [['parts' => [['text' => $prompt]]]]]
                );
                if ($resp->successful()) {
                    $rawText = (string) ($resp->json('candidates.0.content.parts.0.text') ?? '');
                    if (preg_match('/\{.*\}/s', $rawText, $jsonMatch)) {
                        $parsed = json_decode($jsonMatch[0], true);
                        if (is_array($parsed) && ! empty($parsed['summary_en'])) {
                            $score = max(70, min(99, (int) ($parsed['score'] ?? $score)));
                            $summaryEn = (string) $parsed['summary_en'];
                            $summaryId = (string) ($parsed['summary_id'] ?? $summaryId);
                            $source = 'gemini';
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Fallback to deterministic score
            }
        }

        return response()->json([
            'success' => true,
            'score' => $score,
            'verdict' => $verdict,
            'summary_en' => $summaryEn,
            'summary_id' => $summaryId,
            'matched_skills' => count($matched) > 0 ? $matched : ['FULL-STACK WEB', 'LARAVEL', 'UI/UX', 'REST API'],
            'relevant_projects' => $relevantProjects,
            'source' => $source,
        ]);
    }
}
