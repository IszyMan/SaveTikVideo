@extends('layouts.admin')

@section(
    'title',
    'Translate Post - ' . $localeConfig['native']
)

@section('content')

<div class="page-header">

    <div>

        <h1>Translate Post</h1>

        <p class="page-subtitle">
            English → {{ $localeConfig['native'] }}
        </p>

    </div>

    <a
        href="{{ route(
            'admin.posts.translations.index',
            $post
        ) }}"
        class="btn-primary"
        style="width:auto;">

        ← All Translations

    </a>

</div>


@if(session('success'))

    <div class="alert">
        {{ session('success') }}
    </div>

@endif


@if($errors->any())

    <div class="alert">

        <strong>
            Please fix the following:
        </strong>

        <ul style="margin-top:10px;padding-left:18px;">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<form
    action="{{ route(
        'admin.posts.translations.update',
        [
            'post' => $post,
            'locale' => $locale,
        ]
    ) }}"
    method="POST">

    @csrf
    @method('PUT')


    {{-- =========================================================
         POST DETAILS
    ========================================================== --}}

    <div
        style="
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:20px;
            align-items:start;
        ">


        {{-- =====================================================
             ORIGINAL ENGLISH
        ====================================================== --}}

        <div class="card">

            <h2>Original English</h2>


            <div class="form-group">

                <label>
                    Title
                </label>

                <div
                    style="
                        padding:12px;
                        background:#f5f5f5;
                        border-radius:8px;
                        word-break:break-word;
                    ">

                    {{ $post->title }}

                </div>

            </div>


            <div class="form-group">

                <label>
                    Excerpt
                </label>

                <div
                    style="
                        padding:12px;
                        background:#f5f5f5;
                        border-radius:8px;
                        word-break:break-word;
                    ">

                    {!! $post->excerpt !!}

                </div>

            </div>


            <div class="form-group">

                <label>
                    Featured Image Alt
                </label>

                <div
                    style="
                        padding:12px;
                        background:#f5f5f5;
                        border-radius:8px;
                        word-break:break-word;
                    ">

                    {{ $post->featured_image_alt ?: '—' }}

                </div>

            </div>

        </div>


        {{-- =====================================================
             TRANSLATED DETAILS
        ====================================================== --}}

        <div
            class="card"
            dir="{{ $localeConfig['direction'] }}">

            <h2>
                {{ $localeConfig['native'] }}
                Translation
            </h2>


            <div class="form-group">

                <label>
                    Title *
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old(
                        'title',
                        $translation?->title
                    ) }}"
                    style="
                        width:100%;
                        box-sizing:border-box;
                    "
                    required>

            </div>


            <div class="form-group">

                <label>
                    Slug
                </label>

                <input
                    type="text"
                    name="slug"
                    value="{{ old(
                        'slug',
                        $translation?->slug
                    ) }}"
                    style="
                        width:100%;
                        box-sizing:border-box;
                    "
                    placeholder="Leave empty to generate from title">

                <small>
                    URL slug for this language.
                </small>

            </div>


            <div class="form-group">

                <label>
                    Excerpt
                </label>

                <textarea
                    name="excerpt"
                    rows="5"
                    style="
                        width:100%;
                        box-sizing:border-box;
                        resize:vertical;
                    ">{{ old(
                        'excerpt',
                        $translation?->excerpt
                    ) }}</textarea>

            </div>


            <div class="form-group">

                <label>
                    Featured Image Alt
                </label>

                <input
                    type="text"
                    name="featured_image_alt"
                    value="{{ old(
                        'featured_image_alt',
                        $translation?->featured_image_alt
                    ) }}"
                    style="
                        width:100%;
                        box-sizing:border-box;
                    ">

            </div>

        </div>

    </div>


    {{-- =========================================================
         SEO COMPARISON
    ========================================================== --}}

    <div
        style="
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:20px;
            align-items:start;
            margin-top:20px;
        ">


        {{-- =====================================================
             ENGLISH SEO
        ====================================================== --}}

        <div class="card">

            <h2>English SEO</h2>


            <div class="form-group">

                <label>
                    Meta Title
                </label>

                <div
                    style="
                        padding:12px;
                        background:#f5f5f5;
                        border-radius:8px;
                        word-break:break-word;
                        min-height:46px;
                        box-sizing:border-box;
                    ">

                    {{ $post->meta_title ?? $post->title }}

                </div>

            </div>


            <div class="form-group">

                <label>
                    Meta Description
                </label>

                <div
                    style="
                        padding:12px;
                        background:#f5f5f5;
                        border-radius:8px;
                        word-break:break-word;
                        min-height:100px;
                        box-sizing:border-box;
                    ">

                    {{ $post->meta_description ?: $post->excerpt }}

                </div>

            </div>


            <div class="form-group">

                <label>
                    Meta Keywords
                </label>

                <div
                    style="
                        padding:12px;
                        background:#f5f5f5;
                        border-radius:8px;
                        word-break:break-word;
                        min-height:80px;
                        box-sizing:border-box;
                    ">

                    {{ $post->meta_keywords ?: '—' }}

                </div>

            </div>

        </div>


        {{-- =====================================================
             TRANSLATED SEO
        ====================================================== --}}

        <div
            class="card"
            dir="{{ $localeConfig['direction'] }}">

            <h2>
                {{ $localeConfig['native'] }} SEO
            </h2>


            <div class="form-group">

                <label>
                    Meta Title
                </label>

                <input
                    type="text"
                    name="meta_title"
                    maxlength="255"
                    value="{{ old(
                        'meta_title',
                        $translation?->meta_title
                    ) }}"
                    style="
                        width:100%;
                        box-sizing:border-box;
                    ">

            </div>


            <div class="form-group">

                <label>
                    Meta Description
                </label>

                <textarea
                    name="meta_description"
                    rows="4"
                    maxlength="320"
                    style="
                        width:100%;
                        min-height:100px;
                        box-sizing:border-box;
                        resize:vertical;
                    ">{{ old(
                        'meta_description',
                        $translation?->meta_description
                    ) }}</textarea>

            </div>


            <div class="form-group">

                <label>
                    Meta Keywords
                </label>

                <textarea
                    name="meta_keywords"
                    rows="3"
                    maxlength="1000"
                    style="
                        width:100%;
                        min-height:80px;
                        box-sizing:border-box;
                        resize:vertical;
                    ">{{ old(
                        'meta_keywords',
                        $translation?->meta_keywords
                    ) }}</textarea>

            </div>

        </div>

    </div>


    {{-- =========================================================
         ARTICLE BLOCKS
    ========================================================== --}}

    <div
        class="card"
        style="margin-top:20px;">

        <h2>
            Article Translation
        </h2>

        <p>
            Images and block order come from the
            original English article.
        </p>


        @foreach($post->blocks as $block)

            @php

                $blockTranslation =
                    $block->translations
                        ->firstWhere(
                            'locale',
                            $locale
                        );

            @endphp


            <div
                class="content-block"
                style="margin-top:25px;">

                <div class="block-header">

                    <strong>
                        {{ ucfirst($block->type) }}
                    </strong>

                </div>


                {{-- =============================================
                     HEADING
                ============================================== --}}

                @if($block->type === 'heading')

                    <div
                        style="
                            display:grid;
                            grid-template-columns:repeat(2,minmax(0,1fr));
                            gap:20px;
                            align-items:start;
                        ">


                        {{-- ENGLISH HEADING --}}

                        <div>

                            <label>
                                English
                            </label>

                            <div
                                style="
                                    width:100%;
                                    min-height:110px;
                                    padding:12px;
                                    background:#f5f5f5;
                                    border-radius:8px;
                                    word-break:break-word;
                                    box-sizing:border-box;
                                ">

                                {!! $block->content !!}

                            </div>

                        </div>


                        {{-- TRANSLATED HEADING --}}

                        <div
                            dir="{{ $localeConfig['direction'] }}">

                            <label>
                                {{ $localeConfig['native'] }}
                            </label>

                            <textarea
                                name="blocks[{{ $block->id }}][content]"
                                rows="4"
                                dir="{{ $localeConfig['direction'] }}"
                                style="
                                    width:100%;
                                    min-height:110px;
                                    resize:vertical;
                                    box-sizing:border-box;
                                ">{{ old(
                                    "blocks.{$block->id}.content",
                                    $blockTranslation?->content
                                ) }}</textarea>

                        </div>

                    </div>


                {{-- =============================================
                     PARAGRAPH
                ============================================== --}}

                @elseif($block->type === 'paragraph')

                    <div
                        style="
                            display:grid;
                            grid-template-columns:repeat(2,minmax(0,1fr));
                            gap:20px;
                            align-items:start;
                        ">


                        {{-- ENGLISH PARAGRAPH --}}

                        <div>

                            <label>
                                English
                            </label>

                            <div
                                style="
                                    padding:12px;
                                    background:#f5f5f5;
                                    border-radius:8px;
                                    min-height:350px;
                                    box-sizing:border-box;
                                    overflow-wrap:anywhere;
                                ">

                                {!! $block->content !!}

                            </div>

                        </div>


                        {{-- TRANSLATED PARAGRAPH --}}

                        <div
                            dir="{{ $localeConfig['direction'] }}">

                            <label>
                                {{ $localeConfig['native'] }}
                            </label>

                            <textarea
                                name="blocks[{{ $block->id }}][content]"
                                class="translation-tinymce"
                                rows="10"
                                dir="{{ $localeConfig['direction'] }}">{{ old(
                                    "blocks.{$block->id}.content",
                                    $blockTranslation?->content
                                ) }}</textarea>

                        </div>

                    </div>


                {{-- =============================================
                     IMAGE
                ============================================== --}}

                @elseif($block->type === 'image')

                    @if($block->image)

                        <img
                            src="{{ asset(
                                'storage/' . $block->image
                            ) }}"
                            alt="{{ $block->image_alt }}"
                            style="
                                display:block;
                                max-width:500px;
                                width:100%;
                                border-radius:8px;
                                margin-bottom:20px;
                            ">

                    @endif


                    <div
                        style="
                            display:grid;
                            grid-template-columns:repeat(2,minmax(0,1fr));
                            gap:20px;
                            align-items:start;
                        ">


                        {{-- ENGLISH IMAGE ALT --}}

                        <div>

                            <label>
                                English Image Alt
                            </label>

                            <div
                                style="
                                    width:100%;
                                    min-height:48px;
                                    padding:12px;
                                    background:#f5f5f5;
                                    border-radius:8px;
                                    word-break:break-word;
                                    box-sizing:border-box;
                                ">

                                {{ $block->image_alt ?: '—' }}

                            </div>

                        </div>


                        {{-- TRANSLATED IMAGE ALT --}}

                        <div
                            dir="{{ $localeConfig['direction'] }}">

                            <label>
                                {{ $localeConfig['native'] }}
                                Image Alt
                            </label>

                            <input
                                type="text"
                                name="blocks[{{ $block->id }}][image_alt]"
                                dir="{{ $localeConfig['direction'] }}"
                                value="{{ old(
                                    "blocks.{$block->id}.image_alt",
                                    $blockTranslation?->image_alt
                                ) }}"
                                style="
                                    width:100%;
                                    min-height:48px;
                                    box-sizing:border-box;
                                "
                                placeholder="Enter translated image alt text...">

                        </div>

                    </div>


                {{-- =============================================
                     YOUTUBE
                ============================================== --}}

                @elseif($block->type === 'youtube')

                    <div
                        style="
                            padding:12px;
                            background:#f5f5f5;
                            border-radius:8px;
                        ">

                        <strong>
                            Shared YouTube content
                        </strong>

                        <br>

                        {{ $block->content }}

                    </div>

                @endif

            </div>

        @endforeach

    </div>


    {{-- =========================================================
         ACTIONS
    ========================================================== --}}

    <div
        style="
            margin-top:25px;
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        ">

        <button
            type="submit"
            class="btn-success"
            style="width:auto;">

            Save
            {{ $localeConfig['native'] }}
            Translation

        </button>


        <a
            href="{{ route(
                'admin.posts.translations.index',
                $post
            ) }}"
            class="btn-primary"
            style="width:auto;">

            Cancel

        </a>

    </div>

</form>


<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>


@push('scripts')

<script>

document
    .querySelectorAll('.translation-tinymce')
    .forEach(function (element) {

        tinymce.init({

            target: element,

            height: 350,

            menubar: false,

            branding: false,

            promotion: false,

            directionality:
                '{{ $localeConfig['direction'] }}',

            plugins: [
                'lists',
                'link',
                'table',
                'code',
                'codesample',
                'fullscreen',
                'autolink',
                'anchor',
                'searchreplace',
                'visualblocks',
                'wordcount'
            ],

            toolbar:
                'undo redo | ' +
                'blocks | ' +
                'bold italic underline | ' +
                'bullist numlist | ' +
                'link table | ' +
                'blockquote code | ' +
                'removeformat fullscreen',

        });

    });


document
    .querySelector('form')
    .addEventListener(
        'submit',
        function () {

            tinymce.triggerSave();

        }
    );

</script>

@endpush

@endsection