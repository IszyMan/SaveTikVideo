<?php

namespace App\Services\Seo;

use App\Models\Post;
use Illuminate\Support\Collection;

class SitemapService
{
    public const LANGUAGES = [
        'english' => 'en',
        'spanish' => 'es',
        'portuguese' => 'pt',
        'indonesian' => 'id',
        'german' => 'de',
        'vietnamese' => 'vi',
        'arabic' => 'ar',
        'french' => 'fr',
    ];

    private const DOWNLOADER_ROUTES = [
        'TikTok Downloader' => 'tiktok.downloader',
        'X Downloader' => 'x.downloader',        
        'Facebook Downloader' => 'facebook.downloader',
        'Instagram Downloader' => 'instagram.downloader',
        'YouTube Downloader' => 'youtube.downloader',
    ];

    public function sitemaps(): array
    {
        $lastmod = now()->toAtomString();
        $items = [];

        foreach (array_keys(self::LANGUAGES) as $language) {
            $items[] = [
                'url' => route('sitemap.language', ['language' => $language]),
                'lastmod' => $lastmod,
            ];
        }

        return $items;
    }

    public function urls(string $locale = 'en'): array
    {
        abort_unless(in_array($locale, self::LANGUAGES, true), 404);

        $lastmod = now()->toAtomString();

        $urls = [
            [
                'url' => $this->pageUrl('home', $locale),
                'lastmod' => $lastmod,
            ],
            ...$this->downloaderUrls($locale, $lastmod),
        ];

        foreach ([
            'blog.index',
            'about-us',
            'contact',
            'privacy',
            'terms',
            'disclaimer',
            'dmca',
            'faq',
        ] as $routeName) {
            $urls[] = [
                'url' => $this->pageUrl($routeName, $locale),
                'lastmod' => $lastmod,
            ];
        }

        $query = Post::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($locale === 'en') {
            $query
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->chunk(500, function (Collection $posts) use (&$urls, $lastmod) {
                    foreach ($posts as $post) {
                        if (trim((string) $post->slug) === '') {
                            continue;
                        }

                        $urls[] = [
                            'url' => route('blog.show', ['slug' => $post->slug]),
                            'lastmod' => $lastmod,
                        ];
                    }
                });
        } else {
            $translationFilter = static function ($query) use ($locale) {
                $query
                    ->where('locale', $locale)
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '');
            };

            $query
                ->whereHas('translations', $translationFilter)
                ->with(['translations' => $translationFilter])
                ->chunk(500, function (Collection $posts) use (&$urls, $locale, $lastmod) {
                    foreach ($posts as $post) {
                        foreach ($post->translations as $translation) {
                            if (trim((string) $translation->slug) === '') {
                                continue;
                            }

                            $urls[] = [
                                'url' => route('localized.blog.show', [
                                    'locale' => $locale,
                                    'slug' => $translation->slug,
                                ]),
                                'lastmod' => $lastmod,
                            ];
                        }
                    }
                });
        }

        return collect($urls)
            ->unique('url')
            ->map(static fn (array $item): array => array_replace($item, [
                'changefreq' => 'daily',
                'priority' => '1.0',
            ]))
            ->values()
            ->all();
    }

    public function downloaderUrls(string $locale = 'en', ?string $lastmod = null): array
    {
        $lastmod ??= now()->toAtomString();
        $items = [];

        foreach (self::DOWNLOADER_ROUTES as $label => $routeName) {
            $items[] = [
                'label' => $label,
                'url' => $this->pageUrl($routeName, $locale),
                'lastmod' => $lastmod,
            ];
        }

        return $items;
    }

    private function pageUrl(string $routeName, string $locale): string
    {
        if ($locale === 'en') {
            return route($routeName);
        }

        return route('localized.' . $routeName, ['locale' => $locale]);
    }
}