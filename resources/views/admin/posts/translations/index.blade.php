@extends('layouts.admin')

@section('title', 'Post Translations')

@section('content')

<div class="page-header">

    <div>

        <h1>
            Post Translations
        </h1>

        <p class="page-subtitle">
            {{ $post->title }}
        </p>

    </div>

    <a
        href="{{ route(
            'admin.posts.edit',
            $post
        ) }}"
        class="btn-primary"
        style="width:auto;">

        ← Back to English Post

    </a>

</div>


@if(session('success'))

    <div class="alert">
        {{ session('success') }}
    </div>

@endif


<div class="card">

    <h2>
        Original Article
    </h2>

    <p>
        <strong>Language:</strong>
        English
    </p>

    <p>
        <strong>Title:</strong>
        {{ $post->title }}
    </p>

    <p>
        <strong>Status:</strong>
        Original
    </p>

</div>


<div
    style="
        display:grid;
        grid-template-columns:
            repeat(auto-fit,minmax(260px,1fr));
        gap:20px;
        margin-top:20px;
    ">

    @foreach($locales as $localeCode => $localeConfig)

        @php

            $translation = $post->translations
                ->firstWhere(
                    'locale',
                    $localeCode
                );

            $translatedBlockCount =
                $post->blocks
                    ->filter(function ($block) use ($localeCode) {

                        return $block->translations
                            ->contains(
                                'locale',
                                $localeCode
                            );
                    })
                    ->count();

            $totalBlocks =
                $post->blocks->count();

        @endphp


        <div class="card">

            <div
                style="
                    display:flex;
                    justify-content:space-between;
                    gap:10px;
                    align-items:flex-start;
                ">

                <div>

                    <h2 style="margin-bottom:5px;">
                        {{ $localeConfig['native'] }}
                    </h2>

                    <small>
                        {{ strtoupper($localeCode) }}
                    </small>

                </div>


                @if($translation)

                    <span
                        style="
                            padding:5px 10px;
                            border-radius:20px;
                            background:#e8f7ed;
                            font-size:12px;
                            font-weight:600;
                        ">

                        ✓ Started

                    </span>

                @else

                    <span
                        style="
                            padding:5px 10px;
                            border-radius:20px;
                            background:#f3f4f6;
                            font-size:12px;
                            font-weight:600;
                        ">

                        Not started

                    </span>

                @endif

            </div>


            <div style="margin-top:20px;">

                @if($translation)

                    <p>
                        <strong>Title:</strong><br>
                        {{ $translation->title }}
                    </p>

                    <p>
                        <strong>Translated blocks:</strong>

                        {{ $translatedBlockCount }}
                        /
                        {{ $totalBlocks }}
                    </p>

                @else

                    <p>
                        No translation has been
                        created yet.
                    </p>

                @endif

            </div>


            <a
                href="{{ route(
                    'admin.posts.translations.edit',
                    [
                        'post' => $post,
                        'locale' => $localeCode,
                    ]
                ) }}"
                class="btn-primary"
                style="
                    width:100%;
                    margin-top:15px;
                    display:block;
                    text-align:center;
                ">

                {{ $translation
                    ? 'Edit Translation'
                    : 'Start Translation'
                }}

            </a>

        </div>

    @endforeach

</div>

@endsection