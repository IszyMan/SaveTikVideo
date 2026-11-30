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


@section('title', __('disclaimer.seo.title'))

@section('meta_description', __('disclaimer.seo.description'))

@section('canonical', url()->current())


@section('content')

<section class="page-hero">

    <div class="container">

        <span class="page-badge">
            {{ __('disclaimer.hero.badge') }}
        </span>

        <h1>
            {{ __('disclaimer.hero.title') }}
        </h1>

        <p class="hero-text">
            {{ __('disclaimer.hero.description') }}
        </p>

        <x-last-updated :date="__('disclaimer.last_updated')" />

    </div>

</section>


<section class="page-section">

    <div class="container">

        <article class="content-card">

            <h2>
                {{ __('disclaimer.independent_service.title') }}
            </h2>

            <p>
                {{ __('disclaimer.independent_service.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('disclaimer.copyright.title') }}
            </h2>

            <p>
                {{ __('disclaimer.copyright.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('disclaimer.lawful_use.title') }}
            </h2>

            <p>
                {{ __('disclaimer.lawful_use.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('disclaimer.warranty.title') }}
            </h2>

            <p>
                {{ __('disclaimer.warranty.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('disclaimer.third_party.title') }}
            </h2>

            <p>
                {{ __('disclaimer.third_party.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('disclaimer.liability.title') }}
            </h2>

            <p>
                {{ __('disclaimer.liability.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('disclaimer.updates.title') }}
            </h2>

            <p>
                {{ __('disclaimer.updates.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('disclaimer.related.title') }}
            </h2>

            <p>
                {{ __('disclaimer.related.intro') }}

                <a href="{{ $localizedRoute('privacy') }}">
                    {{ __('disclaimer.related.privacy') }}
                </a>,

                <a href="{{ $localizedRoute('terms') }}">
                    {{ __('disclaimer.related.terms') }}
                </a>,

                <a href="{{ $localizedRoute('dmca') }}">
                    {{ __('disclaimer.related.dmca') }}
                </a>,

                <a href="{{ $localizedRoute('faq') }}">
                    {{ __('disclaimer.related.faq') }}
                </a>,

                {{ __('disclaimer.related.or') }}

                <a href="{{ $localizedRoute('contact') }}">
                    {{ __('disclaimer.related.contact') }}
                </a>.
            </p>

        </article>

    </div>

</section>


<x-page-cta/>

@endsection