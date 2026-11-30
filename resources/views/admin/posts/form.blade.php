@php
    $post = $post ?? null;
    $editing = $post !== null;

    $savedBlocks = $post?->blocks ?? collect();

    $blocks = old(
        'blocks',
        $savedBlocks->map(
            fn ($block) => $block->only([
                'id',
                'type',
                'content',
                'image_alt',
                'photo_credit',
            ])
        )->all()
    );

    if (!$blocks && !session()->hasOldInput('blocks')) {
        $blocks = [
            [
                'type' => 'paragraph',
                'content' => '',
            ],
        ];
    }

    $selectedTags = array_map(
        'strval',
        old(
            'tags',
            $post?->tags->pluck('id')->all() ?? []
        )
    );
@endphp

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css"
>

<link
    rel="stylesheet"
    href="{{ asset('css/post-editor.css') }}"
>

<div class="st-post-editor">

    @if ($errors->any())
        <div class="st-errors" role="alert">
            <strong>Please fix the following:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <p role="status">
            {{ session('success') }}
        </p>
    @endif

    <form
        id="post-editor-form"
        method="POST"
        enctype="multipart/form-data"
        action="{{ $editing
            ? route('admin.posts.update', $post)
            : route('admin.posts.store') }}"
    >
        @csrf

        @if ($editing)
            @method('PUT')
        @endif

        <div class="st-layout">

            <div class="st-main">

                {{-- Post details --}}
                <section class="st-section">
                    <h2>Post Details</h2>

                    <div class="st-section-body">

                        <label>
                            Post title

                            <input
                                type="text"
                                name="title"
                                maxlength="255"
                                value="{{ old('title', $post?->title) }}"
                                required
                            >
                        </label>
                        
                         {{-- SEO --}}
                        <section class="st-section">
                            <h2>SEO</h2>
        
                            <div class="st-section-body">
        
                                <label>
                                    Meta description
        
                                    <textarea
                                        name="meta_description"
                                        rows="3"
                                        maxlength="320"
                                    >{{ old('meta_description', $post?->meta_description) }}</textarea>
                                </label>
        
                                <small>
                                    Leave empty to use the Introduction.
                                </small>
        
                                <label>
                                    Meta keywords
        
                                    <textarea
                                        name="meta_keywords"
                                        rows="2"
                                        maxlength="1000"
                                    >{{ old('meta_keywords', $post?->meta_keywords) }}</textarea>
                                </label>
        
                                <small>
                                    Optional. Separate keywords with commas.
                                </small>
        
                            </div>
                        </section>

                        <label>
                            Introduction

                            <textarea
                                name="excerpt"
                                rows="4"
                                required
                            >{{ old('excerpt', $post?->excerpt) }}</textarea>
                        </label>

                    </div>
                </section>

                {{-- Full content --}}
                <section class="st-section">
                    <h2>Body / Full Content</h2>

                    <div class="st-section-body">

                        <p class="st-help">
                            Use the toolbar to add headings, formatting,
                            links, lists and images. Use separate image
                            blocks when you need image alt text and credits.
                        </p>

                        <div id="post-blocks">
                            @foreach ($blocks as $index => $block)
                                @include('admin.posts.block', [
                                    'index' => $index,
                                    'block' => $block,
                                ])
                            @endforeach
                        </div>

                        <div class="st-add-buttons">
                            <button
                                type="button"
                                data-add="paragraph"
                            >
                                + Text editor
                            </button>

                            <button
                                type="button"
                                data-add="heading"
                            >
                                + Heading
                            </button>

                            <button
                                type="button"
                                data-add="image"
                            >
                                + Image
                            </button>

                            <button
                                type="button"
                                data-add="youtube"
                            >
                                + YouTube
                            </button>
                        </div>

                        <p
                            id="editor-error"
                            role="alert"
                            hidden
                        ></p>

                    </div>
                </section>

               

            </div>

            <aside class="st-sidebar">

                {{-- Featured image --}}
                <section class="st-section">
                    <h2>Featured Image</h2>

                    <div class="st-section-body">

                        <label>
                            Upload image (maximum 4 MB)

                            <input
                                type="file"
                                name="featured_image"
                                accept="image/*"
                                data-image-input
                            >
                        </label>

                        <img
                            class="st-preview"
                            alt="Featured image preview"
                            data-image-preview
                            data-original="{{ $post?->featured_image
                                ? asset('storage/' . $post->featured_image)
                                : '' }}"

                            @if ($post?->featured_image)
                                src="{{ asset('storage/' . $post->featured_image) }}"
                            @else
                                hidden
                            @endif
                        >

                        <label>
                            Image alt text

                            <input
                                type="text"
                                name="featured_image_alt"
                                maxlength="255"
                                value="{{ old(
                                    'featured_image_alt',
                                    $post?->featured_image_alt
                                ) }}"
                            >
                        </label>

                        <label>
                            Photo credit

                            <input
                                type="text"
                                name="featured_image_credit"
                                maxlength="255"
                                value="{{ old(
                                    'featured_image_credit',
                                    $post?->featured_image_credit
                                ) }}"
                            >
                        </label>

                    </div>
                </section>

                {{-- Category and tags --}}
                <section class="st-section">
                    <h2>Category and Tags</h2>

                    <div class="st-section-body">

                        <label>
                            Category

                            <select name="category_id">
                                <option value="">
                                    Select category
                                </option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(
                                            (string) old(
                                                'category_id',
                                                $post?->category_id
                                            ) === (string) $category->id
                                        )
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            Tags

                            <select
                                name="tags[]"
                                multiple
                                size="6"
                            >
                                @foreach ($tags as $tag)
                                    <option
                                        value="{{ $tag->id }}"
                                        @selected(
                                            in_array(
                                                (string) $tag->id,
                                                $selectedTags,
                                                true
                                            )
                                        )
                                    >
                                        {{ $tag->name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                    </div>
                </section>

                {{-- Publish --}}
                <section class="st-section">
                    <h2>Publish</h2>

                    <div class="st-section-body">

                        <label>
                            Status

                            <select name="status">
                                <option
                                    value="draft"
                                    @selected(
                                        old(
                                            'status',
                                            $post?->status ?? 'draft'
                                        ) === 'draft'
                                    )
                                >
                                    Draft
                                </option>

                                <option
                                    value="published"
                                    @selected(
                                        old(
                                            'status',
                                            $post?->status ?? 'draft'
                                        ) === 'published'
                                    )
                                >
                                    Published
                                </option>
                            </select>
                        </label>

                        <label>
                            Publication date

                            <input
                                type="datetime-local"
                                name="published_at"
                                value="{{ old(
                                    'published_at',
                                    $post?->published_at?->format('Y-m-d\TH:i')
                                ) }}"
                            >
                        </label>

                        <input
                            type="hidden"
                            name="featured"
                            value="0"
                        >

                        <label class="st-checkbox">
                            <input
                                type="checkbox"
                                name="featured"
                                value="1"
                                @checked(
                                    old(
                                        'featured',
                                        $post?->featured ?? false
                                    )
                                )
                            >

                            Featured post
                        </label>

                        <button
                            class="btn-success"
                            type="submit"
                        >
                            {{ $editing
                                ? 'Save Changes'
                                : 'Create Post' }}
                        </button>

                        <a href="{{ route('admin.posts.index') }}">
                            Cancel
                        </a>

                    </div>
                </section>

            </aside>

        </div>
    </form>

    {{-- Templates for adding content blocks --}}
    @foreach (['paragraph', 'heading', 'image', 'youtube'] as $type)
        <template id="post-template-{{ $type }}">
            @include('admin.posts.block', [
                'index' => 0,
                'block' => ['type' => $type],
            ])
        </template>
    @endforeach

</div>

@push('scripts')
    @include('admin.posts.editor-script')
@endpush