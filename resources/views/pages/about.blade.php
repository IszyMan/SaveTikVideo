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


@section('title', __('about.seo.title'))

@section('meta_description', __('about.seo.description'))

@section('canonical', url()->current())


@section('content')

<section class="page-hero">
    <div class="container">

        <span class="page-badge">
            {{ __('about.hero.badge') }}
        </span>

        <h1>
            {{ __('about.hero.title') }}
        </h1>

        <p class="hero-text">
            {{ __('about.hero.description') }}
        </p>

    </div>
</section>


<section class="page-section">
    <div class="container">

        {{-- Our Mission --}}
        <article class="content-card">

            <h2>
                {{ __('about.mission.title') }}
            </h2>

            <p>
                {{ __('about.mission.paragraph_1') }}
            </p>

            <p>
                {{ __('about.mission.paragraph_2') }}
            </p>

        </article>


        {{-- Why Choose SaveTikVideo --}}
        <article class="content-card">

            <h2>
                {{ __('about.why_choose.title') }}
            </h2>

            <div class="feature-grid">

                @foreach(__('about.why_choose.features') as $feature)

                    <div class="feature-item">

                        <h3>
                            {{ $feature['title'] }}
                        </h3>

                        <p>
                            {{ $feature['description'] }}
                        </p>

                    </div>

                @endforeach

            </div>

        </article>


        {{-- Supported Devices --}}
        <article class="content-card">

            <h2>
                {{ __('about.devices.title') }}
            </h2>

            <p>
                {{ __('about.devices.description') }}
            </p>

            <ul class="check-list">

                @foreach(__('about.devices.items') as $device)

                    <li>
                        {{ $device }}
                    </li>

                @endforeach

            </ul>

        </article>


        {{-- Privacy and Security --}}
        <article class="content-card">

            <h2>
                {{ __('about.privacy.title') }}
            </h2>

            <p>
                {{ __('about.privacy.paragraph_1') }}
            </p>

            <p>
                {{ __('about.privacy.paragraph_2_before_link') }}
                <a href="{{ $localizedRoute('privacy') }}">
                    {{ __('about.privacy.privacy_policy') }}
                </a>.
            </p>

        </article>


        {{-- Responsible Use --}}
        <article class="content-card">

            <h2>
                {{ __('about.responsible_use.title') }}
            </h2>

            <p>
                {{ __('about.responsible_use.paragraph_1') }}
            </p>

            <p>
                {{ __('about.responsible_use.paragraph_2_before_links') }}

                <a href="{{ $localizedRoute('terms') }}">
                    {{ __('about.responsible_use.terms') }}
                </a>

                {{ __('about.responsible_use.and') }}

                <a href="{{ $localizedRoute('disclaimer') }}">
                    {{ __('about.responsible_use.disclaimer') }}
                </a>

                {{ __('about.responsible_use.paragraph_2_after_links') }}
            </p>

        </article>


        {{-- Our Commitment --}}
        <article class="content-card">

            <h2>
                {{ __('about.commitment.title') }}
            </h2>

            <p>
                {{ __('about.commitment.paragraph_1') }}
            </p>

            <p>
                {{ __('about.commitment.paragraph_2_before_contact') }}

                <a href="{{ $localizedRoute('contact') }}">
                    {{ __('about.commitment.contact') }}
                </a>

                {{ __('about.commitment.or_browse') }}

                <a href="{{ $localizedRoute('faq') }}">
                    {{ __('about.commitment.faq') }}
                </a>.
            </p>

        </article>

    </div>
</section>


<section class="page-cta">
    <div class="container">

        <h2>
            {{ __('about.cta.title') }}
        </h2>

        <p>
            {{ __('about.cta.description') }}
        </p>

        <a
            href="{{ $localizedRoute('home') }}"
            class="btn-primary">

            {{ __('about.cta.button') }}

        </a>

    </div>
</section>

@endsection