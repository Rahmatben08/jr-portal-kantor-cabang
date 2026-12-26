<?php

namespace App\Http\Controllers;

use App\Models\BenefitRule;
use App\Models\ClaimRule;
use App\Models\Faq;
use App\Models\Office;
use App\Models\Post;
use App\Models\Regulation;
use App\Models\Setting;
use App\Services\GuideResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PublicPagesController extends Controller
{
    /**
     * Halaman Beranda Publik.
     */
    public function home(): View
    {
        $featuredOffices = Office::query()
            ->with('hours')
            ->where('is_active', true)
            ->whereIn('type', ['head_office', 'regional', 'branch'])
            ->limit(3)
            ->get();

        $latestPosts = Post::query()
            ->with('office')
            ->whereNull('deleted_at')
            ->latestChronological('published_at')
            ->limit(3)
            ->get();

        $stats = [
            'offices_count' => Office::query()->where('is_active', true)->count(),
            'regulations_count' => Regulation::query()->count(),
            'faqs_count' => Faq::query()->where('is_published', true)->count(),
        ];

        return view('pages.home', [
            'featuredOffices' => $featuredOffices,
            'latestPosts' => $latestPosts,
            'stats' => $stats,
        ]);
    }

    /**
     * Lembar Pratinjau & Cetak Panduan Santunan A4 (Figma 06c / 141:137).
     */
    public function guidePrint(Request $request, GuideResolver $resolver): View
    {
        $scenarioInput = (string) $request->query('scenario', 'luka');
        $scenario = in_array($scenarioInput, ['luka', 'cacat', 'meninggal', 'kubur'], true)
            ? $scenarioInput
            : 'luka';

        $coverageInput = (string) $request->query('coverageType', 'road_traffic');
        $coverageType = in_array($coverageInput, ['road_traffic', 'public_transport', 'unknown'], true)
            ? $coverageInput
            : 'road_traffic';

        $modeInput = (string) $request->query('transportMode', 'land');
        $transportMode = in_array($modeInput, ['land', 'sea', 'air'], true)
            ? $modeInput
            : 'land';

        $guideData = $resolver->resolve(
            scenarioCode: $scenario,
            coverageType: $coverageType,
            transportMode: $transportMode
        );

        $deadlineCode = $coverageType === 'public_transport'
            ? 'EXPIRATION_LIMIT_PUB'
            : 'EXPIRATION_LIMIT_ROAD';

        $deadlineRule = ClaimRule::query()
            ->with('regulation')
            ->where('code', $deadlineCode)
            ->first();

        $nowWib = now('Asia/Jakarta');
        $refSuffix = strtoupper(substr(hash('sha256', "{$scenario}|{$coverageType}|{$transportMode}"), 0, 4));
        $referenceCode = '#PND-'.$nowWib->format('Ym').'-'.$refSuffix;
        $printedAtWib = $nowWib->copy()->locale('id')->translatedFormat('d M Y, H:i').' WIB';

        $backUrl = route('public.guide', [
            'step' => 3,
            'scenario' => $scenario,
            'coverageType' => $coverageType,
            'transportMode' => $transportMode,
        ]);

        return view('pages.guide-print', [
            'scenario' => $scenario,
            'coverageType' => $coverageType,
            'transportMode' => $transportMode,
            'guideData' => $guideData,
            'deadlineRule' => $deadlineRule,
            'referenceCode' => $referenceCode,
            'printedAtWib' => $printedAtWib,
            'backUrl' => $backUrl,
        ]);
    }

    /**
     * Halaman Dasar Hukum & Besaran Santunan.
     */
    public function regulations(): View
    {
        $regulations = Regulation::query()->orderBy('year', 'desc')->get();
        $benefitsRoad = BenefitRule::query()->where('coverage_type', 'road_traffic')->orderBy('amount', 'desc')->get();
        $benefitsPub = BenefitRule::query()->where('coverage_type', 'public_transport')->orderBy('amount', 'desc')->get();
        $claimRules = ClaimRule::query()->with('regulation')->get()->keyBy('code');

        return view('pages.regulations', [
            'regulations' => $regulations,
            'benefitsRoad' => $benefitsRoad,
            'benefitsPub' => $benefitsPub,
            'claimRules' => $claimRules,
        ]);
    }

    /**
     * Halaman Tanya Jawab (FAQ).
     */
    public function faq(Request $request): View
    {
        $activeCategory = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));

        $categories = Faq::query()
            ->where('is_published', true)
            ->orderBy('sort')
            ->pluck('category')
            ->unique()
            ->values();

        $query = Faq::query()->where('is_published', true);

        if ($activeCategory !== '' && $categories->contains($activeCategory)) {
            $query->where('category', $activeCategory);
        } else {
            $activeCategory = '';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('question', 'ILIKE', "%{$search}%")
                    ->orWhere('answer', 'ILIKE', "%{$search}%");
            });
        }

        $faqItems = $query->orderBy('sort')->orderBy('id')->get();
        $hasUnverified = Regulation::query()
            ->whereIn('code', ['PMK-15-2017', 'PMK-16-2017', 'PP-17-1965', 'PP-18-1965'])
            ->where(static function ($q): void {
                $q->where('needs_verification', true)->orWhereNull('verified_at');
            })
            ->exists()
            || BenefitRule::query()->where('needs_verification', true)->exists()
            || ClaimRule::query()->where('needs_verification', true)->exists();

        return view('pages.faq', [
            'faqItems' => $faqItems,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'hasUnverified' => $hasUnverified,
        ]);
    }

    /**
     * Halaman Daftar Berita & Edukasi Keselamatan.
     */
    public function news(): View
    {
        $posts = Post::query()
            ->with('office')
            ->whereNull('deleted_at')
            ->latestChronological('published_at')
            ->paginate(6);

        return view('pages.news', [
            'posts' => $posts,
        ]);
    }

    /**
     * Halaman Detail Berita.
     */
    public function newsDetail(string $slug): View
    {
        $post = Post::query()
            ->with('office')
            ->where('slug', $slug)
            ->whereNull('deleted_at')
            ->firstOrFail();

        return view('pages.news-detail', [
            'post' => $post,
        ]);
    }

    /**
     * Halaman Direktori Kanal Resmi Jasa Raharja.
     */
    public function officialChannels(): View
    {
        $channels = Setting::getFooterOfficialChannels();

        return view('pages.official-channels', [
            'officialCallCenter' => $channels['official_call_center']['value'],
            'officialSmsWhatsapp' => $channels['official_sms_whatsapp']['value'],
            'officialWebsiteUrl' => $channels['official_website_url']['value'],
        ]);
    }

    /**
     * Halaman Kebijakan Pelindungan Data Pribadi (UU PDP).
     */
    public function privacy(): View
    {
        $anonymizeAfterMonths = max(1, (int) Setting::getValue('anonymize_after_months', 12));

        return view('pages.privacy', [
            'anonymizeAfterMonths' => $anonymizeAfterMonths,
        ]);
    }

    /**
     * Halaman Penafian Akademik & Batasan Sistem.
     */
    public function disclaimer(): View
    {
        $channels = Setting::getFooterOfficialChannels();

        return view('pages.disclaimer', [
            'officialCallCenter' => $channels['official_call_center']['value'],
        ]);
    }

    /**
     * Kontrol Robots.txt berdasarkan sakelar APP_ALLOW_INDEXING.
     */
    public function robots(): Response
    {
        $allowIndexing = config('app.allow_indexing', false);

        if (! $allowIndexing) {
            $content = "User-agent: *\nDisallow: /\n# Prototipe Penelitian - Pengindeksan dinonaktifkan.\n";
        } else {
            $sitemapUrl = url('/sitemap.xml');
            $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /masuk\nSitemap: {$sitemapUrl}\n";
        }

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }

    /**
     * Peta Situs XML (Sitemap.xml).
     */
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('public.offices'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('public.guide'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('public.regulations'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('public.faq'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('public.news'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('public.channels'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('public.privacy'), 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => route('public.disclaimer'), 'priority' => '0.5', 'changefreq' => 'yearly'],
        ];

        // Kantor aktif
        $offices = Office::query()->where('is_active', true)->select(['slug', 'updated_at'])->get();
        foreach ($offices as $office) {
            $urls[] = [
                'loc' => route('public.offices.detail', $office->slug),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $office->updated_at?->toAtomString(),
            ];
        }

        // Artikel berita
        $posts = Post::query()->whereNull('deleted_at')->select(['slug', 'updated_at'])->get();
        foreach ($posts as $post) {
            $urls[] = [
                'loc' => route('public.news.detail', $post->slug),
                'priority' => '0.6',
                'changefreq' => 'monthly',
                'lastmod' => $post->updated_at?->toAtomString(),
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.htmlspecialchars($url['loc'])."</loc>\n";
            if (! empty($url['lastmod'])) {
                $xml .= "    <lastmod>{$url['lastmod']}</lastmod>\n";
            }
            $xml .= "    <changefreq>{$url['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$url['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
