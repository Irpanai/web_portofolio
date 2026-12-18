<?php

namespace App\Http\Controllers;

use App\Models\PortfolioCatalog;
use App\Models\PortfolioExperience;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioJourney;
use App\Models\PortfolioProject;
use App\Models\PortfolioService;
use App\Models\PortfolioSetting;
use App\Models\PortfolioSkill;
use App\Models\PortfolioStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    private $dataFile = 'portfolio_data.json';

    public function index()
    {
        $this->schedulePageView('analytics_home_views');
        $data = $this->getPortfolioData();
        $github = $this->getGithubStats($data['contact_github'] ?? 'https://github.com/Irpanai');

        return view('welcome', compact('data', 'github'));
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

        return view('project-detail', compact('data', 'project', 'relatedProjects'));
    }

    public function sitemap(): Response
    {
        $data = $this->getPortfolioData();
        $projects = $data['projects'] ?? [];
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('journey'), 'priority' => '0.8', 'changefreq' => 'monthly'],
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
        $analytics = [
            'home_views' => (int) (PortfolioSetting::where('key', 'analytics_home_views')->value('value') ?? 0),
            'journey_views' => (int) (PortfolioSetting::where('key', 'analytics_journey_views')->value('value') ?? 0),
            'project_views' => (int) (PortfolioSetting::where('key', 'analytics_project_views')->value('value') ?? 0),
            'ai_chats' => (int) (PortfolioSetting::where('key', 'analytics_ai_chats')->value('value') ?? 0),
            'total_inquiries' => $inquiries->count(),
            'unread_inquiries' => $inquiries->where('is_read', false)->count(),
        ];

        return view('dashboard', compact('data', 'inquiries', 'analytics'));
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

    private function getGithubStats(string $githubUrl): array
    {
        $username = trim((string) parse_url($githubUrl, PHP_URL_PATH), '/');
        $username = explode('/', $username)[0] ?: 'Irpanai';

        if (app()->runningUnitTests()) {
            return [
                'username' => $username,
                'public_repos' => 12,
                'followers' => 18,
                'repos' => [],
            ];
        }

        return Cache::remember("github_stats_{$username}", 21600, function () use ($username) {
            try {
                $userRes = Http::timeout(2)
                    ->withHeaders(['User-Agent' => 'Portfolio-App'])
                    ->get("https://api.github.com/users/{$username}");

                $reposRes = Http::timeout(2)
                    ->withHeaders(['User-Agent' => 'Portfolio-App'])
                    ->get("https://api.github.com/users/{$username}/repos?sort=updated&per_page=3");

                $user = $userRes->ok() ? $userRes->json() : [];
                $repos = $reposRes->ok() ? $reposRes->json() : [];

                return [
                    'username' => $username,
                    'public_repos' => $user['public_repos'] ?? 0,
                    'followers' => $user['followers'] ?? 0,
                    'repos' => collect(is_array($repos) ? $repos : [])->take(3)->map(fn ($r) => [
                        'name' => $r['name'] ?? '',
                        'description' => $r['description'] ?? '',
                        'language' => $r['language'] ?? 'Code',
                        'stars' => $r['stargazers_count'] ?? 0,
                        'url' => $r['html_url'] ?? "https://github.com/{$username}",
                    ])->all(),
                ];
            } catch (\Throwable $e) {
                return [
                    'username' => $username,
                    'public_repos' => 0,
                    'followers' => 0,
                    'repos' => [],
                ];
            }
        });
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
            $settingKeys = ['hero_name', 'hero_role', 'hero_availability_status', 'hero_bio_en', 'hero_bio_id', 'contact_email', 'contact_github', 'telegram_bot_token', 'telegram_chat_id', 'core_tools', 'hero_image', 'hero_image_align', 'evolution_title_en', 'evolution_desc_en', 'cv_file'];
            foreach ($settingKeys as $key) {
                if (isset($payload[$key])) {
                    PortfolioSetting::updateOrCreate(['key' => $key], ['value' => $payload[$key]]);
                }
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

            Cache::forget('portfolio_data');

            return response()->json(['success' => true, 'message' => 'Content published successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'No data received.'], 400);
    }

    private function getPortfolioData()
    {
        return Cache::remember('portfolio_data', 300, function () {
            $settings = PortfolioSetting::pluck('value', 'key')->toArray();

            return array_merge($settings, [
                'stats' => PortfolioStat::all()->toArray(),
                'skills' => PortfolioSkill::all()->toArray(),
                'projects' => PortfolioProject::all()->toArray(),
                'experiences' => PortfolioExperience::all()->toArray(),
                'services' => PortfolioService::all()->toArray(),
                'catalogs' => PortfolioCatalog::all()->toArray(),
                'journeys' => PortfolioJourney::orderBy('num')->get()->toArray(),
            ]);
        });
    }
}
