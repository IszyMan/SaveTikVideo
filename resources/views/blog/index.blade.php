@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
@endpush

@extends('layouts.app')

@php

    $currentLocale = $locale ?? app()->getLocale();

@endphp

@section('title', __('blog.meta_title'))

@section('meta_description', __('blog.meta_description'))

@section(
    'canonical',
    $currentLocale === 'en'
        ? route('blog.index')
        : route('localized.blog.index', [
            'locale' => $currentLocale,
        ])
)

@section('content')

<section class="blog-hero">

    <div class="container">

        <span class="blog-badge">
            {{ __('blog.badge') }}
        </span>

        <h1>
            {{ __('blog.heading') }}
        </h1>

        <p>
            {{ __('blog.description') }}
        </p>

    </div>

</section>

<section class="blog-list">

    <div class="container">

        @forelse($posts as $post)

            @php

                /*
                |--------------------------------------------------------------------------
                | Selected Post Content
                |--------------------------------------------------------------------------
                |
                | English uses the original posts table.
                |
                | Other languages use the PostTranslation row already loaded
                | by BlogController.
                |
                */

                $translation = $currentLocale === 'en'
                    ? null
                    : $post->translations->first();

                $postTitle = $translation?->title ?? $post->title;

                $postSlug = $translation?->slug ?? $post->slug;

                $postExcerpt = $translation?->excerpt ?? $post->excerpt;

                $imagePath = $post->featured_image;

                $featuredImageUrl = $imagePath
                    ? asset(str_starts_with($imagePath, 'images/') ? $imagePath : 'storage/' . $imagePath)
                    : asset('images/og-image.jpg');

                $featuredImageAlt = $translation?->featured_image_alt
                    ?: $post->featured_image_alt
                    ?: $postTitle;


                /*
                |--------------------------------------------------------------------------
                | Localized Article URL
                |--------------------------------------------------------------------------
                */

                $postUrl = $currentLocale === 'en'
                    ? route('blog.show', [
                        'slug' => $postSlug,
                    ])
                    : route('localized.blog.show', [
                        'locale' => $currentLocale,
                        'slug' => $postSlug,
                    ]);

            @endphp

            <a href="{{ $postUrl }}" class="blog-card">

                <div class="blog-image">

                    <img
                        src="{{ $featuredImageUrl }}"
                        alt="{{ $featuredImageAlt }}"
                        loading="lazy"
                    >

                </div>

                <div class="blog-content">

                    <h2>
                        {{ $postTitle }}
                    </h2>

                    <p>
                        {{ Str::limit(strip_tags($postExcerpt), 160) }}
                    </p>

                    <div class="blog-footer">

                        <time datetime="{{ optional($post->published_at)->toDateString() }}">

                            {{ optional($post->published_at)->format('F j, Y') }}

                        </time>

                        <span class="read-more">
                            {{ __('blog.continue_reading') }}
                        </span>

                    </div>

                </div>

            </a>

        @empty

            <div class="empty-blog">

                <h2>
                    {{ __('blog.no_articles') }}
                </h2>

                <p>
                    {{ __('blog.no_articles_description') }}
                </p>

            </div>

        @endforelse

        <div class="blog-pagination">

            {{ $posts->links() }}

        </div>

    </div>

</section>

@endsection