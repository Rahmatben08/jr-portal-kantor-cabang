<?php

namespace App\Http\Controllers;

use App\Models\BenefitRule;
use App\Models\Faq;
use App\Models\Office;
use App\Models\Post;
use App\Models\Regulation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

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
            ->orderBy('published_at', 'desc')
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
     * Halaman Dasar Hukum & Besaran Santunan.
     */
    public function regulations(): View
    {
        $regulations = Regulation::query()->orderBy('year', 'desc')->get();
        $benefitsRoad = BenefitRule::query()->where('coverage_type', 'road_traffic')->orderBy('amount', 'desc')->get();
        $benefitsPub = BenefitRule::query()->where('coverage_type', 'public_transport')->orderBy('amount', 'desc')->get();

        return view('pages.regulations', [
            'regulations' => $regulations,
            'benefitsRoad' => $benefitsRoad,
            'benefitsPub' => $benefitsPub,
        ]);
    }

    /**
     * Halaman Tanya Jawab (FAQ).
     */
    public function faq(Request $request): View
    {
        $query = Faq::query()->where('is_published', true);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('question', 'ILIKE', "%{$search}%")
                    ->orWhere('answer', 'ILIKE', "%{$search}%");
            });
        }

        $faqs = $query->orderBy('sort')->get()->groupBy('category');

        return view('pages.faq', [
            'faqs' => $faqs,
            'search' => $request->input('q', ''),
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
            ->orderBy('published_at', 'desc')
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
        return view('pages.official-channels');
    }

    /**
     * Halaman Kebijakan Pelindungan Data Pribadi (UU PDP).
     */
    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /**
     * Halaman Penafian Akademik & Batasan Sistem.
     */
    public function disclaimer(): View
    {
        return view('pages.disclaimer');
    }

    /**
     * Kontrol Robots.txt berdasarkan sakelar APP_ALLOW_INDEXING.
     */
    public function robots(): \Illuminate\Http\Response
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
    public function sitemap(): \Illuminate\Http\Response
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

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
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
