@extends('layouts.app')

@php
    $currentLocale = app()->getLocale();

    $localizedRoute = function (
        string $routeName,
        array $parameters = []
    ) use ($currentLocale) {

        if ($currentLocale === 'en') {
            return route($routeName, $parameters);
        }

        return route(
            'localized.' . $routeName,
            array_merge(
                ['locale' => $currentLocale],
                $parameters
            )
        );
    };
@endphp


@section('title', __('dmca.seo.title'))

@section('meta_description', __('dmca.seo.description'))

@section('canonical', url()->current())


@section('content')

<section class="page-hero">

    <div class="container">

        <span class="page-badge">
            {{ __('dmca.hero.badge') }}
        </span>

        <h1>
            {{ __('dmca.hero.title') }}
        </h1>

        <p class="hero-text">
            {{ __('dmca.hero.description') }}
        </p>

        <x-last-updated :date="__('dmca.last_updated')" />

    </div>

</section>


<section class="page-section">

    <div class="container">

        <article class="content-card">

            <h2>
                {{ __('dmca.commitment.title') }}
            </h2>

            <p>
                {{ __('dmca.commitment.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('dmca.copyright_notice.title') }}
            </h2>

            <p>
                {{ __('dmca.copyright_notice.description') }}
            </p>

            <ul class="check-list">

                @foreach(__('dmca.copyright_notice.items') as $item)

                    <li>
                        {{ $item }}
                    </li>

                @endforeach

            </ul>

        </article>


        <article class="content-card">

            <h2>
                {{ __('dmca.counter_notification.title') }}
            </h2>

            <p>
                {{ __('dmca.counter_notification.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('dmca.review_process.title') }}
            </h2>

            <p>
                {{ __('dmca.review_process.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('dmca.contact.title') }}
            </h2>

            <p>
                {{ __('dmca.contact.before_link') }}

                <a href="{{ $localizedRoute('contact') }}">
                    {{ __('dmca.contact.link') }}
                </a>.

                {{ __('dmca.contact.after_link') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('dmca.related.title') }}
            </h2>

            <p>
                {{ __('dmca.related.intro') }}

                <a href="{{ $localizedRoute('privacy') }}">
                    {{ __('dmca.related.privacy') }}
                </a>,

                <a href="{{ $localizedRoute('terms') }}">
                    {{ __('dmca.related.terms') }}
                </a>,

                <a href="{{ $localizedRoute('disclaimer') }}">
                    {{ __('dmca.related.disclaimer') }}
                </a>,

                {{ __('dmca.related.and') }}

                <a href="{{ $localizedRoute('faq') }}">
                    {{ __('dmca.related.faq') }}
                </a>.
            </p>

        </article>

    </div>

</section>


<x-page-cta/>

@endsection