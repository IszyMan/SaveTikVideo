@extends('layouts.app')

@php
    $currentLocale = $locale ?? app()->getLocale();

    $translation = $currentLocale === 'en'
        ? null
        : ($postTranslation ?? $post->translations->firstWhere('locale', $currentLocale));

    $postTitle = $translation?->title ?? $post->title;
    $postExcerpt = $translation?->excerpt ?? $post->excerpt;
    $postSlug = $translation?->slug ?? $post->slug;

    $postMetaTitle = $translation?->meta_title ?: $postTitle;
    $postMetaDescription = $currentLocale === 'en'
        ? $post->meta_description
        : $translation?->meta_description;
    $postMetaKeywords = $currentLocale === 'en'
        ? $post->meta_keywords
        : $translation?->meta_keywords;

    $authorName = $post->author?->name ?? 'SaveTikVideo';

    $blogImageUrl = static function (?string $path): ?string {
        if (! $path) {
            return null;
        }

        return asset(str_starts_with($path, 'images/') ? $path : 'storage/' . $path);
    };

    $featuredImageUrl = $blogImageUrl($post->featured_image);
    $featuredImageAlt = $translation?->featured_image_alt
        ?: $post->featured_image_alt
        ?: $postTitle;

    $categoryTranslation = $currentLocale === 'en'
        ? null
        : $post->category?->translations->firstWhere('locale', $currentLocale);
    $categoryName = $categoryTranslation?->name ?? $post->category?->name;

    $articleUrl = $currentLocale === 'en'
        ? route('blog.show', ['slug' => $postSlug])
        : route('localized.blog.show', [
            'locale' => $currentLocale,
            'slug' => $postSlug,
        ]);

    $blogUrl = $currentLocale === 'en'
        ? route('blog.index')
        : route('localized.blog.index', ['locale' => $currentLocale]);

    $homeUrl = $currentLocale === 'en'
        ? route('home')
        : route('localized.home', ['locale' => $currentLocale]);

    $paragraphText = $post->blocks
        ->where('type', 'paragraph')
        ->map(function ($block) use ($currentLocale) {
            return $currentLocale === 'en'
                ? $block->content
                : $block->translations->firstWhere('locale', $currentLocale)?->content;
        })
        ->filter()
        ->implode(' ');

    $descriptionText = $postMetaDescription ?: $postExcerpt ?: $paragraphText;
    $seoDescription = \Illuminate\Support\Str::limit(
        trim(preg_replace(
            '/\s+/u',
            ' ',
            html_entity_decode(
                strip_tags((string) $descriptionText),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            )
        )),
        160,
        ''
    );

    $seoKeywords = $postMetaKeywords;

    if ($currentLocale === 'en' && ! $seoKeywords) {
        $seoKeywords = 'TikTok downloader, download TikTok videos, TikTok video downloader, download TikTok without watermark, SaveTikVideo';
    }

    if ($currentLocale === 'en') {
        $readingTime = $post->reading_time;
    } else {
        $plainReadingText = trim(strip_tags($paragraphText));
        $wordCount = preg_match_all('/[\p{L}\p{N}]+/u', $plainReadingText);
        $readingTime = max(1, (int) ceil(($wordCount ?: 0) / 200));
    }

    $dateFormats = [
        'en' => 'F j, Y',
        'es' => 'j \d\e F \d\e Y',
        'pt' => 'j \d\e F \d\e Y',
        'id' => 'j F Y',
        'de' => 'j. F Y',
        'vi' => 'j \t\h\á\n\g n, Y',
        'ar' => 'j F Y',
        'fr' => 'j F Y',
    ];

    $dateFormat = $dateFormats[$currentLocale] ?? 'j F Y';

    $publishedDate = $post->published_at
        ? $post->published_at->copy()->locale($currentLocale)->translatedFormat($dateFormat)
        : null;

    $displayDate = now('Africa/Lagos')->locale($currentLocale);

    $updatedLabels = [
        'en' => 'Last updated',
        'es' => 'Última actualización',
        'pt' => 'Última atualização',
        'id' => 'Terakhir diperbarui',
        'de' => 'Zuletzt aktualisiert',
        'vi' => 'Cập nhật lần cuối',
        'ar' => 'آخر تحديث',
        'fr' => 'Dernière mise à jour',
    ];
@endphp

@section('title', $postMetaTitle)
@section('author', $authorName)
@section('meta_description', $seoDescription)
@section('canonical', $articleUrl)
@section('og_type', 'article')
@section('og_image', $featuredImageUrl ?? asset('images/og-image.jpg'))
@section('og_image_alt', $featuredImageAlt)

@if ($seoKeywords)
    @section('keywords', $seoKeywords)
@endif

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/blog-show.css') }}">

    <style>
        .article-wrapper .article-header {
            margin-block: 22px 26px;
        }

        .article-wrapper .article-header .article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-start;
            gap: 8px 16px;
            margin: 0;
            color: #374151;
            font-size: 13px;
            line-height: 1.5;
        }

        .article-wrapper .article-meta .article-category {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border: 0;
            border-radius: 999px;
            background: #16833f;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            line-height: 1.3;
            text-transform: uppercase;
        }

        .article-wrapper .article-meta .article-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            max-width: 100%;
            margin: 0;
            padding: 0;
        }

        .article-wrapper .article-meta .article-meta-icon {
            display: inline-block;
            flex-shrink: 0;
            color: #8b95a3;
            font-size: 15px;
            line-height: 1;
        }

        .article-wrapper .article-meta-author strong {
            color: #1769ff;
            font-weight: 700;
        }

        .article-wrapper .article-header .stv-blog-updated {
            display: block;
            margin: 7px 0 22px;
            padding: 0;
            color: #64748b;
            font-size: 11px;
            font-weight: 400;
            line-height: 1.5;
        }

        .article-wrapper .article-header h1 {
            margin: 0 0 14px;
            color: #111827;
            font-size: clamp(23px, 2.5vw, 34px);
            font-weight: 800;
            line-height: 1.3;
            overflow-wrap: anywhere;
            text-align: start;
        }

        .article-wrapper .article-header .article-excerpt {
            margin: 0;
            text-align: start;
        }

        .article-content .article-block-image {
            display: block;
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 70vh;
            margin: 0 auto;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .article-wrapper .article-header {
                margin-block: 16px 22px;
            }

            .article-wrapper .article-header .article-meta {
                gap: 6px 9px;
                font-size: 11px;
            }

            .article-wrapper .article-meta .article-category {
                padding: 3px 8px;
                font-size: 10px;
            }

            .article-wrapper .article-meta .article-meta-item {
                gap: 4px;
            }

            .article-wrapper .article-meta .article-meta-icon {
                width: 12px;
                font-size: 12px;
            }

            .article-wrapper .article-header .stv-blog-updated {
                margin: 6px 0 16px;
                font-size: 10px;
            }

            .article-wrapper .article-header h1 {
                font-size: 23px;
                line-height: 1.3;
            }
        }
    </style>
@endpush

@section('content')
    <section class="article-wrapper">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ $homeUrl }}">{{ __('blog.home') }}</a>
                <span class="separator">→</span>
                <a href="{{ $blogUrl }}">{{ __('blog.blog') }}</a>
                <span class="separator">→</span>
                <span class="current">{{ $postTitle }}</span>
            </div>

            @if ($featuredImageUrl)
                <div class="featured-image">
                    <img
                        src="{{ $featuredImageUrl }}"
                        alt="{{ $featuredImageAlt }}"
                        loading="eager"
                        decoding="async"
                    >
                </div>
            @endif

            <div class="article-header">
                <div class="article-meta">
                    @if ($categoryName)
                        <span class="article-category">{{ $categoryName }}</span>
                    @endif

                    <span class="article-meta-item article-meta-author">
                        <span class="article-meta-icon" aria-hidden="true">✍️</span>
                        <span>
                            {{ __('blog.by') }}
                            <strong>{{ $authorName }}</strong>
                        </span>
                    </span>

                    @if ($publishedDate)
                        <span class="article-meta-item">
                            <span class="article-meta-icon" aria-hidden="true">▣</span>
                            <time datetime="{{ $post->published_at->toDateString() }}">
                                {{ $publishedDate }}
                            </time>
                        </span>
                    @endif

                    <span class="article-meta-item">
                        <span class="article-meta-icon" aria-hidden="true">◷</span>
                        <span>{{ $readingTime }} {{ __('blog.min_read') }}</span>
                    </span>

                    <span class="article-meta-item">
                        <span class="article-meta-icon" aria-hidden="true">◉</span>
                        <span>{{ number_format($post->views) }} {{ __('blog.views') }}</span>
                    </span>

                    <span class="article-meta-item">
                        <svg
                            class="article-meta-icon"
                            width="15"
                            height="15"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            aria-hidden="true"
                        >
                            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" />
                        </svg>
                        <span>
                            {{ number_format($post->comment_count ?? 0) }}
                            {{ __('blog.comments') }}
                        </span>
                    </span>
                </div>
                <br>

                <p class="stv-blog-updated">
                    {{ $updatedLabels[$currentLocale] ?? $updatedLabels['en'] }}:
                    <time datetime="{{ $displayDate->toDateString() }}">
                        {{ $displayDate->translatedFormat($dateFormat) }}
                    </time>
                </p>

                <h1>{{ $postTitle }}</h1>

                @if ($postExcerpt)
                    <div class="article-excerpt">{!! $postExcerpt !!}</div>
                @endif
            </div>

            <article class="article-content">
                @foreach ($post->blocks as $block)
                    @php
                        $blockTranslation = $currentLocale === 'en'
                            ? null
                            : $block->translations->firstWhere('locale', $currentLocale);

                        $blockContent = $currentLocale === 'en'
                            ? $block->content
                            : $blockTranslation?->content;
                    @endphp

                    @switch($block->type)
                        @case('heading')
                            @if ($blockContent)
                                <h2>{!! $blockContent !!}</h2>
                            @endif
                            @break

                        @case('paragraph')
                            @if ($blockContent)
                                {!! $blockContent !!}
                            @endif
                            @break

                        @case('image')
                            @php
                                $blockImageUrl = $blogImageUrl($block->image);
                                $blockImageAlt = $currentLocale === 'en'
                                    ? ($block->image_alt ?: $postTitle)
                                    : ($blockTranslation?->image_alt ?: $featuredImageAlt ?: $postTitle);
                            @endphp

                            @if ($blockImageUrl)
                                <figure>
                                    <img
                                        class="article-block-image"
                                        src="{{ $blockImageUrl }}"
                                        alt="{{ $blockImageAlt }}"
                                        loading="lazy"
                                        decoding="async"
                                    >

                                    @if ($block->photo_credit)
                                        <figcaption>
                                            {{ __('blog.photo') }}: {{ $block->photo_credit }}
                                        </figcaption>
                                    @endif
                                </figure>
                            @endif
                            @break

                        @case('youtube')
                            @if ($blockContent)
                                <div class="youtube">{!! $blockContent !!}</div>
                            @endif
                            @break
                    @endswitch
                @endforeach
            </article>

            <section class="share-section">
                <h3>{{ __('blog.share_article') }}</h3>

                <div class="share-links">
                    <a
                        target="_blank"
                        rel="noopener noreferrer"
                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($articleUrl) }}"
                    >
                        Facebook
                    </a>
                    <a
                        target="_blank"
                        rel="noopener noreferrer"
                        href="https://twitter.com/intent/tweet?url={{ urlencode($articleUrl) }}"
                    >
                        X
                    </a>
                </div>
            </section>

            @if ($relatedPosts->isNotEmpty())
                <section class="related-posts">
                    <h2>{{ __('blog.related_articles') }}</h2>

                    <div class="related-grid">
                        @foreach ($relatedPosts as $related)
                            @php
                                $relatedTranslation = $currentLocale === 'en'
                                    ? null
                                    : $related->translations->firstWhere('locale', $currentLocale);
                            @endphp

                            @continue($currentLocale !== 'en' && ! filled($relatedTranslation?->slug))

                            @php
                                $relatedTitle = $relatedTranslation?->title ?? $related->title;
                                $relatedSlug = $relatedTranslation?->slug ?? $related->slug;
                                $relatedImageAlt = $relatedTranslation?->featured_image_alt
                                    ?: $related->featured_image_alt
                                    ?: $relatedTitle;

                                $relatedImage = $blogImageUrl($related->featured_image)
                                    ?? asset('images/og-image.jpg');

                                $relatedUrl = $currentLocale === 'en'
                                    ? route('blog.show', ['slug' => $relatedSlug])
                                    : route('localized.blog.show', [
                                        'locale' => $currentLocale,
                                        'slug' => $relatedSlug,
                                    ]);
                            @endphp

                            <article class="related-card">
                                <a href="{{ $relatedUrl }}">
                                    <img
                                        src="{{ $relatedImage }}"
                                        alt="{{ $relatedImageAlt }}"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    <h3>{{ $relatedTitle }}</h3>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="comment-box">
                <h2>{{ __('blog.leave_comment') }}</h2>

                <form>
                    <input type="text" placeholder="{{ __('blog.your_name') }}">
                    <input type="email" placeholder="{{ __('blog.your_email') }}">
                    <textarea rows="6" placeholder="{{ __('blog.write_comment') }}"></textarea>
                    <button type="submit">{{ __('blog.post_comment') }}</button>
                </form>
            </section>
        </div>
    </section>
@endsection