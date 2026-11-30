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


@section('title', __('terms.seo.title'))

@section('meta_description', __('terms.seo.description'))

@section('canonical', url()->current())


@section('content')

<section class="page-hero">

    <div class="container">

        <span class="page-badge">
            {{ __('terms.hero.badge') }}
        </span>

        <h1>
            {{ __('terms.hero.title') }}
        </h1>

        <p class="hero-text">
            {{ __('terms.hero.description') }}
        </p>

        <x-last-updated :date="__('terms.last_updated')" />

    </div>

</section>


<section class="page-section">

    <div class="container">

        <article class="content-card">

            <h2>
                {{ __('terms.acceptance.title') }}
            </h2>

            <p>
                {{ __('terms.acceptance.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.service.title') }}
            </h2>

            <p>
                {{ __('terms.service.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.responsibilities.title') }}
            </h2>

            <p>
                {{ __('terms.responsibilities.description') }}
            </p>

            <ul class="check-list">

                @foreach(__('terms.responsibilities.items') as $item)

                    <li>
                        {{ $item }}
                    </li>

                @endforeach

            </ul>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.intellectual_property.title') }}
            </h2>

            <p>
                {{ __('terms.intellectual_property.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.prohibited_uses.title') }}
            </h2>

            <p>
                {{ __('terms.prohibited_uses.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.warranties.title') }}
            </h2>

            <p>
                {{ __('terms.warranties.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.liability.title') }}
            </h2>

            <p>
                {{ __('terms.liability.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.changes.title') }}
            </h2>

            <p>
                {{ __('terms.changes.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('terms.related.title') }}
            </h2>

            <p>
                {{ __('terms.related.intro') }}

                <a href="{{ $localizedRoute('privacy') }}">
                    {{ __('terms.related.privacy') }}
                </a>,

                <a href="{{ $localizedRoute('disclaimer') }}">
                    {{ __('terms.related.disclaimer') }}
                </a>,

                <a href="{{ $localizedRoute('dmca') }}">
                    {{ __('terms.related.dmca') }}
                </a>,

                {{ __('terms.related.and') }}

                <a href="{{ $localizedRoute('contact') }}">
                    {{ __('terms.related.contact') }}
                </a>

                {{ __('terms.related.ending') }}
            </p>

        </article>

    </div>

</section>


<x-page-cta/>

@endsection