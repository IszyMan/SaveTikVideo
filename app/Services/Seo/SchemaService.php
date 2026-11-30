<?php

namespace App\Services\Seo;
use App\Models\Post;

class SchemaService
{
    
    /**
     * Current application locale.
     */
    protected function locale(): string
    {
        return app()->getLocale();
    }
    
    
    /**
     * URL of the homepage for the current locale.
     *
     * English keeps the original root URL.
     * Other languages use their localized prefix.
     */
    protected function homeUrl(): string
    {
        $locale = $this->locale();
    
        if ($locale === 'en') {
            return route('home');
        }
    
        return route('localized.home', [
            'locale' => $locale,
        ]);
    }
    
    
    /**
     * Generate a public page URL for the current locale.
     *
     * English keeps the original route.
     * Other languages use the localized route.
     */
    protected function localizedUrl(
        string $routeName,
        array $parameters = []
    ): string {
        $locale = $this->locale();
    
        if ($locale === 'en') {
            return route($routeName, $parameters);
        }
    
        return route(
            'localized.' . $routeName,
            array_merge(
                ['locale' => $locale],
                $parameters
            )
        );
    }
    
    
    /**
     * Render a schema array as JSON-LD.
     */
    protected function render(array $schema): string
    {
        return sprintf(
            '<script type="application/ld+json">%s</script>',
            json_encode(
                $schema,
                JSON_UNESCAPED_SLASHES |
                JSON_UNESCAPED_UNICODE |
                JSON_PRETTY_PRINT
            )
        );
    }
    
    
    
    protected function organization(): array
    {
        return [
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "@id" => url('/') . "#organization",
    
            "name" => "SaveTikVideo",
    
            "url" => url('/'),
    
            "logo" => [
                "@type" => "ImageObject",
                "@id" => url('/') . "#logo",
                "url" => asset('images/SaveTikVideoLogo.png'),
            ],
    
            "description" => __('common.site_description'),
    
            "foundingDate" => "2026",
    
            "email" => "support@savetikvideo.com",
    
            "knowsAbout" => [
                "TikTok",
                "Video Download",
                "HD Video",
                "MP4 Download",
                "No Watermark",
            ],
    
            "inLanguage" => $this->locale(),
        ];
    }
    
    protected function website(): array
    {
        return [
            "@context" => "https://schema.org",
            "@type" => "WebSite",
            "@id" => url('/') . "#website",
    
            "url" => url('/'),
    
            "name" => "SaveTikVideo",
    
            "description" => __('home.meta_description'),
    
            "about" => [
                "@id" => url('/') . "#organization",
            ],
    
            "publisher" => [
                "@id" => url('/') . "#organization",
            ],
    
            "inLanguage" => $this->locale(),
        ];
    }
    
    
    protected function webApplication(): array
    {
        return [
            "@context" => "https://schema.org",
            "@type" => "WebApplication",
    
            "@id" => url('/') . "#webapp",
    
            "name" => "SaveTikVideo",
    
            "url" => $this->homeUrl(),
    
            "applicationCategory" => "MultimediaApplication",
    
            "operatingSystem" => "Any",
    
            "offers" => [
                "@type" => "Offer",
                "price" => "0",
                "priceCurrency" => "USD",
            ],
    
            "publisher" => [
                "@id" => url('/') . "#organization",
            ],
    
            "browserRequirements" => "Requires JavaScript",
    
            "featureList" => [
                __('downloader.features.fast_title'),
                __('downloader.features.quality_title'),
                __('downloader.features.login_title'),
            ],
    
            "inLanguage" => $this->locale(),
    
            "isAccessibleForFree" => true,
        ];
    }
    
    protected function softwareApplication(): array
    {
        return [
            "@context" => "https://schema.org",
            "@type" => "SoftwareApplication",
    
            "@id" => url('/') . "#software",
    
            "name" => "SaveTikVideo",
    
            "url" => $this->homeUrl(),
    
            "applicationCategory" => "UtilitiesApplication",
    
            "operatingSystem" => "Windows, macOS, Linux, Android, iOS",
    
            "description" => __('home.meta_description'),
    
            "softwareVersion" => "1.0",
    
            "isAccessibleForFree" => true,
    
            "screenshot" => asset('images/og-image.jpg'),
    
            "offers" => [
                "@type" => "Offer",
                "price" => "0",
                "priceCurrency" => "USD",
            ],
    
            "publisher" => [
                "@id" => url('/') . "#organization",
            ],
    
            "inLanguage" => $this->locale(),
        ];
    }
    
    protected function imageObject(): array
    {
        return [
            "@context" => "https://schema.org",
            "@type" => "ImageObject",
    
            "@id" => url('/') . "#logo",
    
            "name" => "SaveTikVideo Logo",
    
            "contentUrl" => asset('images/SaveTikVideoLogo.png'),
    
            "url" => asset('images/SaveTikVideoLogo.png'),
    
            "caption" => "SaveTikVideo",
        ];
    }
    
    
    protected function homePage(): array
    {
        $homeUrl = $this->homeUrl();
    
        return [
            "@context" => "https://schema.org",
            "@type" => "WebPage",
    
            "@id" => $homeUrl . "#webpage",
    
            "url" => $homeUrl,
    
            "name" => __('home.meta_title'),
    
            "description" => __('home.meta_description'),
    
            "isPartOf" => [
                "@id" => url('/') . "#website",
            ],
    
            "about" => [
                "@id" => url('/') . "#organization",
            ],
    
            "primaryImageOfPage" => [
                "@id" => url('/') . "#logo",
            ],
    
            "datePublished" => "2026-08-04",
    
            "dateModified" => now()->toDateString(),
    
            "inLanguage" => $this->locale(),
        ];
    }
    
    protected function homeFAQ(): array
    {
        $faqEntries = [
            'downloader.faq.universal.free',
            'downloader.faq.universal.multiple',
            'downloader.faq.universal.watermark',
            'downloader.faq.common.install',
            'downloader.faq.common.phone',
        ];

        $items = [];

        foreach ($faqEntries as $entry) {
            $questionKey = $entry . '_question';
            $answerKey = $entry . '_answer';

            if (! \Illuminate\Support\Facades\Lang::has($questionKey) ||
                ! \Illuminate\Support\Facades\Lang::has($answerKey)) {
                continue;
            }

            $items[] = [
                'question' => __($questionKey),
                'answer' => __($answerKey),
            ];
        }
    
        $mainEntity = [];
    
        foreach ($items as $item) {
    
            $answer = $item['answer']
                ?? trim(
                    ($item['answer_before_link'] ?? '') .
                    ' ' .
                    ($item['link'] ?? '') .
                    ' ' .
                    ($item['answer_after_link'] ?? '')
                );
    
            $mainEntity[] = [
                "@type" => "Question",
    
                "name" => $item['question'],
    
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => $answer,
                ],
            ];
        }
    
        return [
            "@context" => "https://schema.org",
            "@type" => "FAQPage",
    
            "@id" => $this->homeUrl() . "#faq",
    
            "url" => $this->homeUrl(),
    
            "inLanguage" => $this->locale(),
    
            "mainEntity" => $mainEntity,
        ];
    }
    
    public function home(): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->webApplication()),
            $this->render($this->softwareApplication()),
            $this->render($this->imageObject()),
    
            // page specific
            $this->render($this->homePage()),
            $this->render($this->homeFAQ()),
    
        ]);
    }
    
    
    protected function aboutPage(): array
    {
        $aboutUrl = $this->localizedUrl('about-us');
        return [
            "@context" => "https://schema.org",
            "@type" => "AboutPage",
            "@id" => $aboutUrl . "#webpage",
            "url" => $aboutUrl,
            "name" => __('about.seo.title'),
            "description" => __('about.seo.description'),
            "isPartOf" => [
                "@id" => url('/') . "#website",
            ],
            "about" => [
                "@id" => url('/') . "#organization",
            ],
            "publisher" => [
                "@id" => url('/') . "#organization",
            ],
            "primaryImageOfPage" => [
                "@id" => url('/') . "#logo",
            ],
            "inLanguage" => $this->locale(),
        ];
    }
    
    public function about(): string
    {
        return implode("\n",[
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->imageObject()),
            $this->render($this->aboutPage()),
    
        ]);
    }
    
    
    protected function contactPage(): array
    {
        $contactUrl = $this->localizedUrl('contact');
        return [
            "@context" => "https://schema.org",
            "@type" => "ContactPage",
            "@id" => $contactUrl . "#webpage",
            "url" => $contactUrl,
            "name" => __('contact.seo.title'),
            "description" => __('contact.seo.description'),
            "isPartOf" => [
                "@id" => url('/') . "#website",
            ],
            "about" => [
                "@id" => url('/') . "#organization",
            ],
            "publisher" => [
                "@id" => url('/') . "#organization",
            ],
            "primaryImageOfPage" => [
                "@id" => url('/') . "#logo",
            ],
            "inLanguage" => $this->locale(),
        ];
    }
    
    public function contact(): string
    {
        return implode("\n",[
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->imageObject()),
            $this->render($this->contactPage()),
    
        ]);
    }
    
    protected function privacyPage(): array
    {
        $privacyUrl = $this->localizedUrl('privacy');
    
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $privacyUrl . '#webpage',
            'url' => $privacyUrl,
            'name' => __('privacy.seo.title'),
            'description' => __('privacy.seo.description'),
            'isPartOf' => [
                '@id' => url('/') . '#website',
            ],
            'about' => [
                '@id' => url('/') . '#organization',
            ],
            'publisher' => [
                '@id' => url('/') . '#organization',
            ],
            'primaryImageOfPage' => [
                '@id' => url('/') . '#logo',
            ],
            'inLanguage' => $this->locale(),
        ];
    }
    
    
    
    public function privacy(): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->imageObject()),
            $this->render($this->privacyPage()),
    
        ]);
    }
    
    
    protected function termsPage(): array
    {
        $termsUrl = $this->localizedUrl('terms');
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $termsUrl . '#webpage',
            'url' => $termsUrl,
            'name' => __('terms.seo.title'),
            'description' => __('terms.seo.description'),
            'isPartOf' => [
                '@id' => url('/') . '#website',
            ],
            'about' => [
                '@id' => url('/') . '#organization',
            ],
            'publisher' => [
                '@id' => url('/') . '#organization',
            ],
            'primaryImageOfPage' => [
                '@id' => url('/') . '#logo',
            ],
            'inLanguage' => $this->locale(),
        ];
    }
    
    public function terms(): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->imageObject()),
            $this->render($this->termsPage()),
    
        ]);
    }
    
    
    protected function disclaimerPage(): array
    {
        $disclaimerUrl = $this->localizedUrl('disclaimer');
    
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $disclaimerUrl . '#webpage',
            'url' => $disclaimerUrl,
            'name' => __('disclaimer.seo.title'),
            'description' => __('disclaimer.seo.description'),
            'isPartOf' => [
                '@id' => url('/') . '#website',
            ],
            'about' => [
                '@id' => url('/') . '#organization',
            ],
            'publisher' => [
                '@id' => url('/') . '#organization',
            ],
            'primaryImageOfPage' => [
                '@id' => url('/') . '#logo',
            ],
            'inLanguage' => $this->locale(),
        ];
    }
    
    public function disclaimer(): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->imageObject()),
            $this->render($this->disclaimerPage()),
    
        ]);
    }
        
    
    protected function dmcaPage(): array
    {
        $dmcaUrl = $this->localizedUrl('dmca');
    
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $dmcaUrl . '#webpage',
            'url' => $dmcaUrl,
            'name' => __('dmca.seo.title'),
            'description' => __('dmca.seo.description'),
            
            'isPartOf' => [
                '@id' => url('/') . '#website',
            ],
            'about' => [
                '@id' => url('/') . '#organization',
            ],
            'publisher' => [
                '@id' => url('/') . '#organization',
            ],
            'primaryImageOfPage' => [
                '@id' => url('/') . '#logo',
            ],
    
            'inLanguage' => $this->locale(),
        ];
    }
    
    public function dmca(): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->imageObject()),
            $this->render($this->dmcaPage()),
    
        ]);
    }
    
   protected function faqPage(): array
    {
        $faqUrl = $this->localizedUrl('faq');
        $items = __('faq.items');
        $mainEntity = [];
    
        foreach ($items as $item) {
            $mainEntity[] = [
                '@type' => 'Question',
                'name' => $item['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['answer'],
                ],
            ];
        }
    
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            '@id' => $faqUrl . '#webpage',
            'url' => $faqUrl,
            'name' => __('faq.seo.title'),
            'description' => __('faq.seo.description'),
            'isPartOf' => [
                '@id' => url('/') . '#website',
            ],
            'about' => [
                '@id' => url('/') . '#organization',
            ],
            'publisher' => [
                '@id' => url('/') . '#organization',
            ],
            'inLanguage' => $this->locale(),
            'mainEntity' => $mainEntity,
        ];
    }
    
    public function faq(): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
            $this->render($this->website()),
            $this->render($this->imageObject()),
            $this->render($this->faqPage()),
    
        ]);
    }
    
    protected function blogPage(): array
    {
        $locale = $this->locale();
    
        $blogUrl = $locale === 'en'
            ? route('blog.index')
            : route('localized.blog.index', [
                'locale' => $locale,
            ]);
    
        return [
            "@context" => "https://schema.org",
    
            "@type" => "Blog",
    
            "@id" => $blogUrl . "#blog",
    
            "url" => $blogUrl,
    
            "name" => __('blog.meta_title'),
    
            "description" => __('blog.meta_description'),
    
            "publisher" => [
                "@id" => url('/') . "#organization",
            ],
    
            "isPartOf" => [
                "@id" => url('/') . "#website",
            ],
    
            "inLanguage" => $locale,
        ];
    }
    
    
    /**
     * Get the translation belonging to the current locale.
     */
    protected function postTranslation(Post $post)
    {
        $locale = $this->locale();
    
        if ($locale === 'en') {
            return null;
        }
    
        /*
        |--------------------------------------------------------------------------
        | Use Already Loaded Translation When Available
        |--------------------------------------------------------------------------
        */
    
        if ($post->relationLoaded('translations')) {
    
            $translation = $post->translations
                ->firstWhere('locale', $locale);
    
            if ($translation) {
                return $translation;
            }
        }
    
    
        /*
        |--------------------------------------------------------------------------
        | Database Fallback
        |--------------------------------------------------------------------------
        */
    
        return $post->translations()
            ->where('locale', $locale)
            ->first();
    }
    
    
    /**
     * Generate the canonical article URL for the current locale.
     */
    protected function blogPostUrl(
        Post $post,
        $translation = null
    ): string {
        $locale = $this->locale();
    
        if ($locale === 'en') {
    
            return route('blog.show', [
                'slug' => $post->slug,
            ]);
        }
    
        if (! $translation) {
    
            /*
            |--------------------------------------------------------------------------
            | Safety Fallback
            |--------------------------------------------------------------------------
            |
            | A localized article should normally never reach this point without
            | its translation because BlogController already resolves the localized
            | post through post_translations.
            |
            */
    
            return route('localized.blog.index', [
                'locale' => $locale,
            ]);
        }
    
        return route('localized.blog.show', [
            'locale' => $locale,
            'slug' => $translation->slug,
        ]);
    }
    
    
    protected function blogPosting(Post $post): array
    {
        $locale = $this->locale();
    
        $translation = $this->postTranslation($post);
    
        $articleUrl = $this->blogPostUrl(
            $post,
            $translation
        );
    
        $headline = $translation?->title
            ?? $post->title;
    
        $description = $translation?->meta_description
            ?: $translation?->excerpt
            ?: $post->meta_description
            ?: $post->excerpt;
    
        $featuredImageAlt = $translation?->featured_image_alt
            ?: $post->featured_image_alt
            ?: $headline;
    
        $imageUrl = $post->featured_image
            ? asset('storage/' . $post->featured_image)
            : asset('images/og-image.jpg');
    
        return [
            "@context" => "https://schema.org",
    
            "@type" => "BlogPosting",
    
            "@id" => $articleUrl . "#blogposting",
    
            "url" => $articleUrl,
    
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id" => $articleUrl,
            ],
    
            "headline" => $headline,
    
            "description" => $description,
    
            "image" => [
                "@type" => "ImageObject",
                "url" => $imageUrl,
                "contentUrl" => $imageUrl,
                "caption" => $featuredImageAlt,
            ],
    
            "datePublished" =>
                optional($post->published_at)?->toIso8601String(),
    
            "dateModified" =>
                optional($post->updated_at)?->toIso8601String(),
    
            "author" => [
                "@type" => "Person",
                "name" => $post->author->name,
            ],
    
            "publisher" => [
                "@id" => url('/') . "#organization",
            ],
    
            "isPartOf" => [
                "@id" => url('/') . "#website",
            ],
    
            "inLanguage" => $locale,
        ];
    }
    
    
    protected function breadcrumb(Post $post): array
    {
        $locale = $this->locale();
    
        $translation = $this->postTranslation($post);
    
        $articleUrl = $this->blogPostUrl(
            $post,
            $translation
        );
    
        $homeUrl = $locale === 'en'
            ? route('home')
            : route('localized.home', [
                'locale' => $locale,
            ]);
    
        $blogUrl = $locale === 'en'
            ? route('blog.index')
            : route('localized.blog.index', [
                'locale' => $locale,
            ]);
    
        $postTitle = $translation?->title
            ?? $post->title;
    
        return [
            "@context" => "https://schema.org",
    
            "@type" => "BreadcrumbList",
    
            "@id" => $articleUrl . "#breadcrumb",
    
            "itemListElement" => [
    
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => __('blog.home'),
                    "item" => $homeUrl,
                ],
    
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => __('blog.blog'),
                    "item" => $blogUrl,
                ],
    
                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => $postTitle,
                    "item" => $articleUrl,
                ],
    
            ],
        ];
    }
    
    
    public function blogIndex(): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
    
            $this->render($this->website()),
    
            $this->render($this->imageObject()),
    
            $this->render($this->blogPage()),
    
        ]);
    }
    
    
    public function blogPost(Post $post): string
    {
        return implode("\n", [
    
            $this->render($this->organization()),
    
            $this->render($this->website()),
    
            $this->render($this->imageObject()),
    
            $this->render($this->blogPosting($post)),
    
            $this->render($this->breadcrumb($post)),
    
        ]);
    }
}