<?php

namespace App\Http\Controllers;

use App\Services\Seo\SitemapService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(SitemapService $sitemapService): Response
    {
        return $this->xmlResponse([
            'type' => 'index',
            'items' => $sitemapService->sitemaps(),
        ]);
    }

    public function language(
        SitemapService $sitemapService,
        string $language
    ): Response {
        $locale = SitemapService::LANGUAGES[$language] ?? null;

        abort_unless($locale, 404);

        return $this->xmlResponse([
            'type' => 'urls',
            'items' => $sitemapService->urls($locale),
        ]);
    }

    public function style(SitemapService $sitemapService): Response
    {
        return response()
            ->view('seo.sitemap', [
                'type' => 'style',
                'downloaderLinks' => [
                    [
                        'label' => 'Home',
                        'url' => route('home'),
                        'lastmod' => now()->toAtomString(),
                    ],
                    ...$sitemapService->downloaderUrls(),
                ],
            ])
            ->header(
                'Content-Type',
                'application/xslt+xml; charset=UTF-8'
            );
    }

    private function xmlResponse(array $data): Response
    {
        return response()
            ->view('seo.sitemap', $data)
            ->header(
                'Content-Type',
                'application/xml; charset=UTF-8'
            )
            ->header('Cache-Control', 'no-store');
    }
}