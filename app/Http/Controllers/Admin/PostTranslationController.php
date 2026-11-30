<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostTranslationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Supported Translation Locales
    |--------------------------------------------------------------------------
    */

    private function translationLocales(): array
    {
        return collect(
            config('locales.supported', [])
        )
            ->except('en')
            ->all();
    }


    /*
    |--------------------------------------------------------------------------
    | Validate Locale
    |--------------------------------------------------------------------------
    */

    private function ensureSupportedLocale(string $locale): void
    {
        if (! array_key_exists(
            $locale,
            $this->translationLocales()
        )) {
            abort(404);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Translation Overview
    |--------------------------------------------------------------------------
    */

    public function index(Post $post)
    {
        $post->load([
            'translations',
            'blocks.translations',
        ]);

        $locales = $this->translationLocales();

        return view(
            'admin.posts.translations.index',
            compact(
                'post',
                'locales'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Edit Translation
    |--------------------------------------------------------------------------
    */

    public function edit(Post $post, string $locale)
    {
        $this->ensureSupportedLocale($locale);

        $post->load([
            'category',
            'translations',
            'blocks' => function ($query) {
                $query->orderBy('sort_order');
            },
            'blocks.translations',
        ]);

        $translation = $post->translations
            ->firstWhere('locale', $locale);

        $localeConfig = config(
            "locales.supported.{$locale}"
        );

        return view(
            'admin.posts.translations.edit',
            compact(
                'post',
                'translation',
                'locale',
                'localeConfig'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Save Translation
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Post $post,
        string $locale
    ) {
        $this->ensureSupportedLocale($locale);

        $existingTranslation = $post->translations()
            ->where('locale', $locale)
            ->first();

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',

                Rule::unique(
                    'post_translations',
                    'slug'
                )
                    ->where(
                        fn ($query) =>
                            $query->where(
                                'locale',
                                $locale
                            )
                    )
                    ->ignore(
                        $existingTranslation?->id
                    ),
            ],

            'excerpt' => [
                'nullable',
                'string',
            ],

            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
                'max:320',
            ],

            'meta_keywords' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'featured_image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],

            'blocks' => [
                'nullable',
                'array',
            ],

            'blocks.*.content' => [
                'nullable',
                'string',
            ],

            'blocks.*.image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Generate Localized Slug
        |--------------------------------------------------------------------------
        */

        $slug = trim(
            $validated['slug'] ?? ''
        );

        if ($slug === '') {

            $slug = Str::slug(
                $validated['title']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Unicode Slug Fallback
        |--------------------------------------------------------------------------
        |
        | Str::slug() can return an empty string for some writing systems.
        | In that case we keep a cleaned version of the translated title.
        |
        */

        if ($slug === '') {

            $slug = trim(
                preg_replace(
                    '/\s+/u',
                    '-',
                    $validated['title']
                ),
                '-'
            );
        }


        DB::transaction(
            function () use (
                $request,
                $post,
                $locale,
                $validated,
                $slug
            ) {

                /*
                |--------------------------------------------------------------------------
                | Post Translation
                |--------------------------------------------------------------------------
                */

                $post->translations()->updateOrCreate(
                    [
                        'locale' => $locale,
                    ],
                    [
                        'title' =>
                            $validated['title'],

                        'slug' =>
                            $slug,

                        'excerpt' =>
                            $validated['excerpt']
                            ?? null,

                        'meta_title' =>
                            $validated['meta_title']
                            ?? null,

                        'meta_description' =>
                            $validated['meta_description']
                            ?? null,

                        'meta_keywords' =>
                            $validated['meta_keywords']
                            ?? null,

                        'featured_image_alt' =>
                            $validated['featured_image_alt']
                            ?? null,
                    ]
                );


                /*
                |--------------------------------------------------------------------------
                | Block Translations
                |--------------------------------------------------------------------------
                */

                foreach (
                    $request->input(
                        'blocks',
                        []
                    )
                    as $blockId => $blockData
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Security: Block Must Belong To Post
                    |--------------------------------------------------------------------------
                    */

                    $block = $post->blocks()
                        ->whereKey($blockId)
                        ->first();

                    if (! $block) {
                        continue;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Translation Values
                    |--------------------------------------------------------------------------
                    */

                    $content = $blockData['content']
                        ?? null;

                    $imageAlt = $blockData['image_alt']
                        ?? null;


                    /*
                    |--------------------------------------------------------------------------
                    | Empty Translation
                    |--------------------------------------------------------------------------
                    |
                    | If both fields are empty, remove an existing translation
                    | instead of storing an empty translation record.
                    |
                    */

                    if (
                        blank($content) &&
                        blank($imageAlt)
                    ) {

                        $block->translations()
                            ->where(
                                'locale',
                                $locale
                            )
                            ->delete();

                        continue;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Save Translation
                    |--------------------------------------------------------------------------
                    */

                    $block->translations()
                        ->updateOrCreate(
                            [
                                'locale' => $locale,
                            ],
                            [
                                'content' => $content,
                                'image_alt' => $imageAlt,
                            ]
                        );
                }
            }
        );


        return redirect()
            ->route(
                'admin.posts.translations.edit',
                [
                    'post' => $post,
                    'locale' => $locale,
                ]
            )
            ->with(
                'success',
                'Translation saved successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Translation
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Post $post,
        string $locale
    ) {
        $this->ensureSupportedLocale($locale);

        DB::transaction(
            function () use ($post, $locale) {

                $post->translations()
                    ->where(
                        'locale',
                        $locale
                    )
                    ->delete();

                foreach ($post->blocks as $block) {

                    $block->translations()
                        ->where(
                            'locale',
                            $locale
                        )
                        ->delete();
                }
            }
        );


        return redirect()
            ->route(
                'admin.posts.translations.index',
                $post
            )
            ->with(
                'success',
                'Translation deleted successfully.'
            );
    }
}