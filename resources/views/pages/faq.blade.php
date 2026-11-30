@extends('layouts.app')


@section('title', __('faq.seo.title'))

@section('meta_description', __('faq.seo.description'))

@section('canonical', url()->current())


@section('content')

<section class="page-hero">

    <div class="container">

        <span class="page-badge">
            {{ __('faq.hero.badge') }}
        </span>

        <h1>
            {{ __('faq.hero.title') }}
        </h1>

        <p class="hero-text">
            {{ __('faq.hero.description') }}
        </p>

    </div>

</section>


<section class="page-section">

    <div class="container">

        <div class="content-card">

            <h2>
                {{ __('faq.general.title') }}
            </h2>


            @foreach(__('faq.items') as $index => $item)

                <div class="faq-item">

                    <h3>
                        {{ $index + 1 }}. {{ $item['question'] }}
                    </h3>

                    <p>
                        {{ $item['answer'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

</section>


<x-page-cta/>

@endsection