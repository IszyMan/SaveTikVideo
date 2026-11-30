<!DOCTYPE html>
@php
    $currentLocale = app()->getLocale();
    $supportedLocales = config('locales.supported', []);
    $currentLocaleConfig = $supportedLocales[$currentLocale]
        ?? $supportedLocales['en']
        ?? [];

    $routeForLocale = static function (
        string $locale,
        string $name,
        array $parameters = [],
    ): string {
        return $locale === 'en'
            ? route($name, $parameters)
            : route('localized.' . $name, ['locale' => $locale] + $parameters);
    };

    $localizedRoute = static fn (string $name, array $parameters = []): string
        => $routeForLocale($currentLocale, $name, $parameters);

    $platformLinks = [
        'tiktok.downloader' => ['tiktok_downloader', 'TikTok Downloader'],
        'x.downloader' => ['x_downloader', 'X Downloader'],
        'instagram.downloader' => ['instagram_downloader', 'Instagram Downloader'],
        'facebook.downloader' => ['facebook_downloader', 'Facebook Downloader'],
        'youtube.downloader' => ['youtube_downloader', 'YouTube Downloader'],
    ];

    $platformLabel = static function (string $key, string $fallback): string {
        $translationKey = 'common.' . $key;

        return \Illuminate\Support\Facades\Lang::has($translationKey)
            ? __($translationKey)
            : $fallback;
    };

    $currentRoute = request()->route()?->getName() ?? '';
    $pageRoute = \Illuminate\Support\Str::after($currentRoute, 'localized.');

    if ($pageRoute === 'download') {
        $pageRoute = 'home';
    } elseif (str_ends_with($pageRoute, '.download')) {
        $pageRoute = substr($pageRoute, 0, -strlen('.download')) . '.downloader';
    }

    $isBlogArticle = $pageRoute === 'blog.show';
    $staticRoutes = ['about-us', 'contact', 'privacy', 'terms', 'disclaimer', 'dmca', 'faq'];
    $isStaticPage = in_array($pageRoute, $staticRoutes, true);
    $isPlatformPage = isset($platformLinks[$pageRoute]);

    $languageUrls = [];
    $hreflangUrls = [];

    foreach ($supportedLocales as $localeCode => $localeConfig) {
        $languageUrl = $routeForLocale($localeCode, 'home');
        $alternateUrl = null;

        if ($isBlogArticle) {
            $languageUrl = $routeForLocale($localeCode, 'blog.index');

            if (isset($post)) {
                $slug = $localeCode === 'en'
                    ? $post->slug
                    : $post->translations->firstWhere('locale', $localeCode)?->slug;

                if ($slug) {
                    $languageUrl = $routeForLocale($localeCode, 'blog.show', ['slug' => $slug]);
                    $alternateUrl = $languageUrl;
                }
            }
        } elseif ($pageRoute === 'blog.index') {
            $languageUrl = $routeForLocale($localeCode, 'blog.index');
        } elseif ($pageRoute === 'home' || $isStaticPage || $isPlatformPage) {
            $languageUrl = $routeForLocale($localeCode, $pageRoute);

            if ($pageRoute === 'home' || $isStaticPage) {
                $alternateUrl = $languageUrl;
            }
        }

        $languageUrls[$localeCode] = $languageUrl;

        if ($alternateUrl !== null) {
            $hreflangUrls[$localeCode] = [
                'code' => $localeConfig['hreflang'] ?? $localeCode,
                'url' => $alternateUrl,
            ];
        }
    }
@endphp
<html
    lang="{{ $currentLocaleConfig['html_lang'] ?? $currentLocale }}"
    dir="{{ $currentLocaleConfig['direction'] ?? 'ltr' }}"
>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('common.site_name'))</title>
    <meta name="description" content="@yield('meta_description', __('common.site_description'))">
    <meta name="keywords" content="@yield('keywords')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    @foreach ($hreflangUrls as $alternate)
        <link rel="alternate" hreflang="{{ $alternate['code'] }}" href="{{ $alternate['url'] }}">
    @endforeach

    @if (isset($hreflangUrls['en']))
        <link rel="alternate" hreflang="x-default" href="{{ $hreflangUrls['en']['url'] }}">
    @endif

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="SaveTikVideo">
    <meta property="og:title" content="@yield('title', __('common.site_name'))">
    <meta property="og:description" content="@yield('meta_description', __('common.site_description'))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'SaveTikVideo')">
    <meta property="og:locale" content="{{ $currentLocaleConfig['og_locale'] ?? 'en_US' }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', __('common.site_name'))">
    <meta name="twitter:description" content="@yield('meta_description', __('common.site_description'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-image.jpg'))">

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-7SPR1L31S3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            window.dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', 'G-7SPR1L31S3');
    </script>
    <script src="{{ asset('js/app.js') }}" defer></script>

    @isset($schema)
        {!! $schema !!}
    @endisset

    @stack('styles')
    @stack('head')
</head>
<body>
    <header>
        <div class="container">
            <a href="{{ $localizedRoute('home') }}" class="logo">
                <img
                    src="{{ asset('images/SaveTikVideoLogo.png') }}"
                    alt="SaveTikVideo"
                    class="logo-image"
                >
            </a>

            <div class="header-navigation">
                <nav aria-label="Main navigation">
                    @foreach ($platformLinks as $routeName => [$translation, $fallback])
                        <a href="{{ $localizedRoute($routeName) }}">
                            {{ $platformLabel($translation, $fallback) }}
                        </a>
                    @endforeach

                    <a href="{{ $localizedRoute('blog.index') }}">{{ __('common.blog') }}</a>
                    <a href="{{ $localizedRoute('contact') }}">{{ __('common.contact') }}</a>
                </nav>
            </div>

            <div class="header-actions">
                <div class="language-switcher">
                    <button
                        id="languageButton"
                        class="language-button"
                        type="button"
                        aria-controls="languageDropdown"
                        aria-expanded="false"
                    >
                        <span class="language-globe" aria-hidden="true">🌐</span>
                        <span class="language-name">
                            {{ $currentLocaleConfig['native'] ?? strtoupper($currentLocale) }}
                        </span>
                        <span class="language-code">{{ strtoupper($currentLocale) }}</span>
                        <span class="language-arrow" aria-hidden="true">▾</span>
                    </button>

                    <div id="languageDropdown" class="language-dropdown">
                        @foreach ($supportedLocales as $localeCode => $localeConfig)
                            <a
                                href="{{ $languageUrls[$localeCode] }}"
                                class="{{ $currentLocale === $localeCode ? 'active' : '' }}"
                                lang="{{ $localeConfig['html_lang'] ?? $localeCode }}"
                                dir="{{ $localeConfig['direction'] ?? 'ltr' }}"
                                @if ($currentLocale === $localeCode) aria-current="true" @endif
                            >
                                {{ $localeConfig['native'] ?? strtoupper($localeCode) }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <button
                    id="menuButton"
                    class="menu-button"
                    type="button"
                    aria-label="Open menu"
                    aria-controls="mobileMenu"
                    aria-expanded="false"
                >
                    <span id="menuIcon" aria-hidden="true">☰</span>
                </button>
            </div>
        </div>
    </header>

    @php
        $headerDate = now('Africa/Lagos')->locale(app()->getLocale());
    @endphp

    <div class="stv-current-date">
        <time datetime="{{ $headerDate->toDateString() }}">
        {{ $headerDate->translatedFormat('M j, Y') }}
    </time>
    </div>

    <div id="mobileMenu" class="mobile-menu">
        @foreach ($platformLinks as $routeName => [$translation, $fallback])
            <a href="{{ $localizedRoute($routeName) }}">
                {{ $platformLabel($translation, $fallback) }}
            </a>
        @endforeach

        <a href="{{ $localizedRoute('blog.index') }}">{{ __('common.blog') }}</a>
        <a href="{{ $localizedRoute('contact') }}">{{ __('common.contact') }}</a>
    </div>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="footer-container">
            <div>
                <h3>{{ __('common.site_name') }}</h3>
                <p>{{ __('common.footer_description') }}</p>
            </div>

            <div>
                <h4>{{ __('common.quick_links') }}</h4>

                

                <a href="{{ $localizedRoute('blog.index') }}">{{ __('common.blog') }}</a>
                <a href="{{ $localizedRoute('privacy') }}">{{ __('common.privacy') }}</a>
                <a href="{{ $localizedRoute('terms') }}">{{ __('common.terms') }}</a>
                <a href="{{ $localizedRoute('contact') }}">{{ __('common.contact') }}</a>
                <a href="{{ $localizedRoute('about-us') }}">{{ __('common.footer_about') }}</a>
                <a href="{{ $localizedRoute('disclaimer') }}">{{ __('common.footer_disclaimer') }}</a>
                <a href="{{ $localizedRoute('dmca') }}">{{ __('common.footer_dmca') }}</a>
                <a href="{{ $localizedRoute('faq') }}">{{ __('common.footer_faq') }}</a>
            </div>

            <div>
                <h4>{{ __('common.supported_platforms') }}</h4>                
                @foreach ($platformLinks as $routeName => [$translation, $fallback])
                    <a href="{{ $localizedRoute($routeName) }}">
                       <p> ✅{{ $platformLabel($translation, $fallback) }}</p>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="copyright">
            © {{ date('Y') }} {{ __('common.site_name') }}.
            {{ __('common.all_rights_reserved') }}
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuButton = document.getElementById('menuButton');
            const mobileMenu = document.getElementById('mobileMenu');
            const menuIcon = document.getElementById('menuIcon');
            const languageButton = document.getElementById('languageButton');
            const languageDropdown = document.getElementById('languageDropdown');

            const setMobileMenuOpen = (isOpen) => {
                mobileMenu.classList.toggle('show', isOpen);
                menuButton.setAttribute('aria-expanded', String(isOpen));
                menuButton.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
                menuIcon.textContent = isOpen ? '×' : '☰';
            };

            const setLanguageMenuOpen = (isOpen) => {
                languageDropdown.classList.toggle('show', isOpen);
                languageButton.setAttribute('aria-expanded', String(isOpen));
            };

            menuButton.addEventListener('click', () => {
                const isOpen = !mobileMenu.classList.contains('show');
                setLanguageMenuOpen(false);
                setMobileMenuOpen(isOpen);
            });

            languageButton.addEventListener('click', () => {
                const isOpen = !languageDropdown.classList.contains('show');
                setMobileMenuOpen(false);
                setLanguageMenuOpen(isOpen);
            });

            document.addEventListener('click', (event) => {
                if (!languageButton.contains(event.target) && !languageDropdown.contains(event.target)) {
                    setLanguageMenuOpen(false);
                }

                if (!menuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                    setMobileMenuOpen(false);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') {
                    return;
                }

                if (languageDropdown.classList.contains('show')) {
                    setLanguageMenuOpen(false);
                    languageButton.focus();
                } else if (mobileMenu.classList.contains('show')) {
                    setMobileMenuOpen(false);
                    menuButton.focus();
                }
            });

            window.matchMedia('(max-width: 992px)').addEventListener('change', (event) => {
                if (!event.matches) {
                    setMobileMenuOpen(false);
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>