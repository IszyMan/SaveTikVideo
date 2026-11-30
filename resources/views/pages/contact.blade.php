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


@section('title', __('contact.seo.title'))

@section('meta_description', __('contact.seo.description'))

@section('canonical', url()->current())


@section('content')

<section class="page-hero">

    <div class="container">

        <span class="page-badge">
            {{ __('contact.hero.badge') }}
        </span>

        <h1>
            {{ __('contact.hero.title') }}
        </h1>

        <p class="hero-text">
            {{ __('contact.hero.description') }}
        </p>

    </div>

</section>


<section class="page-section">

    <div class="container">

        <div class="contact-grid">

            {{-- Contact Information --}}
            <div class="content-card">

                <h2>
                    {{ __('contact.contact.title') }}
                </h2>

                <p>
                    {{ __('contact.contact.description') }}
                </p>

                <div class="contact-info">

                    <div class="contact-item">

                        <h3>
                            {{ __('contact.contact.email_title') }}
                        </h3>

                        <p>
                            contact@savetikvideo.com
                        </p>

                    </div>


                    <div class="contact-item">

                        <h3>
                            {{ __('contact.contact.response_time_title') }}
                        </h3>

                        <p>
                            {{ __('contact.contact.response_time') }}
                        </p>

                    </div>


                    <div class="contact-item">

                        <h3>
                            {{ __('contact.contact.support_topics_title') }}
                        </h3>

                        <ul class="check-list">

                            @foreach(__('contact.contact.support_topics') as $topic)

                                <li>
                                    {{ $topic }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                </div>

            </div>


            {{-- Contact Form --}}
            <div class="content-card">

                <h2>
                    {{ __('contact.form.title') }}
                </h2>

                <form
                    class="contact-form"
                    method="POST"
                    action="#"
                >

                    @csrf

                    <div class="form-group">

                        <label for="name">
                            {{ __('contact.form.name_label') }}
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="{{ __('contact.form.name_placeholder') }}"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="email">
                            {{ __('contact.form.email_label') }}
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="{{ __('contact.form.email_placeholder') }}"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="subject">
                            {{ __('contact.form.subject_label') }}
                        </label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="{{ __('contact.form.subject_placeholder') }}"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="message">
                            {{ __('contact.form.message_label') }}
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            placeholder="{{ __('contact.form.message_placeholder') }}"
                            required
                        ></textarea>

                    </div>


                    <button
                        type="submit"
                        class="btn-primary"
                    >
                        {{ __('contact.form.submit') }}
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>


<section class="page-section">

    <div class="container">

        <div class="content-card">

            <h2>
                {{ __('contact.before_contacting.title') }}
            </h2>

            <p>
                {{ __('contact.before_contacting.intro') }}

                <a href="{{ $localizedRoute('faq') }}">
                    {{ __('contact.before_contacting.faq') }}
                </a>.

                {{ __('contact.before_contacting.review') }}

                <a href="{{ $localizedRoute('privacy') }}">
                    {{ __('contact.before_contacting.privacy') }}
                </a>,

                <a href="{{ $localizedRoute('terms') }}">
                    {{ __('contact.before_contacting.terms') }}
                </a>,

                <a href="{{ $localizedRoute('disclaimer') }}">
                    {{ __('contact.before_contacting.disclaimer') }}
                </a>,

                {{ __('contact.before_contacting.and') }}

                <a href="{{ $localizedRoute('dmca') }}">
                    {{ __('contact.before_contacting.dmca') }}
                </a>

                {{ __('contact.before_contacting.ending') }}
            </p>

        </div>

    </div>

</section>


<x-page-cta/>

@endsection