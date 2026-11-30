<?php

namespace App\Http\Controllers;

use App\Services\Seo\SchemaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private const LOCALES = [
        'en',
        'es',
        'pt',
        'id',
        'de',
        'vi',
        'ar',
        'fr',
    ];

    public function index(
        Request $request,
        SchemaService $schemaService
    ) {
        $locale = app()->getLocale();

        if (in_array($locale, self::LOCALES, true)) {
            $request->session()->put('pwa_locale', $locale);
        }

        $sharedUrl = $this->extractTikTokUrl([
            $request->query('shared_url'),
        ]);

        $response = response()->view('home', [
            'schema' => $schemaService->home(),
            'sharedUrl' => $sharedUrl,
        ]);

        if ($request->query->has('shared_url')) {
            $response->headers->set(
                'Cache-Control',
                'private, no-store'
            );

            $response->headers->set(
                'X-Robots-Tag',
                'noindex, follow'
            );
        }

        return $response;
    }

    public function share(Request $request): RedirectResponse
    {
        $request->validate([
            'url' => ['nullable', 'string', 'max:10000'],
            'text' => ['nullable', 'string', 'max:10000'],
            'title' => ['nullable', 'string', 'max:10000'],
        ]);

        $sharedUrl = $this->extractTikTokUrl([
            $request->query('url'),
            $request->query('text'),
            $request->query('title'),
        ]);

        $locale = $request->session()->get('pwa_locale', 'en');

        if (! in_array($locale, self::LOCALES, true)) {
            $locale = 'en';
        }

        $parameters = $locale === 'en'
            ? []
            : ['locale' => $locale];

        if ($sharedUrl !== null) {
            $parameters['shared_url'] = $sharedUrl;
        }

        $destination = route(
            $locale === 'en' ? 'home' : 'localized.home',
            $parameters
        );

        $response = redirect()->to($destination);

        if ($sharedUrl === null) {
            $response->withErrors([
                'url' => 'No valid TikTok link was found. Please paste a TikTok video link.',
            ]);
        }

        $response->headers->set('Cache-Control', 'no-store');
        $response->headers->set('X-Robots-Tag', 'noindex, follow');

        return $response;
    }

    private function extractTikTokUrl(array $values): ?string
    {
        foreach ($values as $value) {
            if (! is_string($value) || strlen($value) > 10000) {
                continue;
            }

            preg_match_all(
                '~https?://[^\s<>"\']+~iu',
                $value,
                $matches
            );

            foreach ($matches[0] as $candidate) {
                $candidate = rtrim($candidate, '.,;!?)]}');

                if (! filter_var($candidate, FILTER_VALIDATE_URL)) {
                    continue;
                }

                $parts = parse_url($candidate);

                if (
                    ! is_array($parts)
                    || isset($parts['user'])
                    || isset($parts['pass'])
                    || isset($parts['port'])
                ) {
                    continue;
                }

                $host = strtolower($parts['host'] ?? '');
                $scheme = strtolower($parts['scheme'] ?? '');

                if (! in_array($scheme, ['http', 'https'], true)) {
                    continue;
                }

                if (
                    $host === 'tiktok.com'
                    || str_ends_with($host, '.tiktok.com')
                ) {
                    return $candidate;
                }
            }
        }

        return null;
    }
}