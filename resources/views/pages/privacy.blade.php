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


@section('title', __('privacy.seo.title'))

@section('meta_description', __('privacy.seo.description'))

@section('canonical', url()->current())


@section('content')

<section class="page-hero">

    <div class="container">

        <span class="page-badge">
            {{ __('privacy.hero.badge') }}
        </span>

        <h1>
            {{ __('privacy.hero.title') }}
        </h1>

        <p class="hero-text">
            {{ __('privacy.hero.description') }}
        </p>

        <x-last-updated :date="__('privacy.last_updated')" />

    </div>

</section>


<section class="page-section">

    <div class="container">

        <article class="content-card">

            <h2>
                {{ __('privacy.introduction.title') }}
            </h2>

            <p>
                {{ __('privacy.introduction.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.information.title') }}
            </h2>

            <p>
                {{ __('privacy.information.description') }}
            </p>

            <ul class="check-list">

                @foreach(__('privacy.information.items') as $item)

                    <li>
                        {{ $item }}
                    </li>

                @endforeach

            </ul>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.usage.title') }}
            </h2>

            <p>
                {{ __('privacy.usage.description') }}
            </p>

            <ul class="check-list">

                @foreach(__('privacy.usage.items') as $item)

                    <li>
                        {{ $item }}
                    </li>

                @endforeach

            </ul>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.cookies.title') }}
            </h2>

            <p>
                {{ __('privacy.cookies.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.third_party.title') }}
            </h2>

            <p>
                {{ __('privacy.third_party.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.security.title') }}
            </h2>

            <p>
                {{ __('privacy.security.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.children.title') }}
            </h2>

            <p>
                {{ __('privacy.children.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.updates.title') }}
            </h2>

            <p>
                {{ __('privacy.updates.description') }}
            </p>

        </article>


        <article class="content-card">

            <h2>
                {{ __('privacy.contact.title') }}
            </h2>

            <p>
                {{ __('privacy.contact.before_link') }}

                <a href="{{ $localizedRoute('contact') }}">
                    {{ __('privacy.contact.link') }}
                </a>.
            </p>

        </article>

    </div>

</section>


<x-page-cta/>

@endsection