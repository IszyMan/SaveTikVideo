<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\PostTranslation;
use Illuminate\Http\Request;
use App\Services\Seo\SchemaService;

class BlogController extends Controller
{
    public function __construct(
        protected SchemaService $schemaService
    ) {}

    /**
     * Blog homepage
     */
    public function index(Request $request)
    {
        $locale = app()->getLocale();

        /*
        |--------------------------------------------------------------------------
        | English Blog
        |--------------------------------------------------------------------------
        |
        | English continues using the original posts/categories tables.
        |
        */

        if ($locale === 'en') {

            $posts = Post::published()
                ->with([
                    'author',
                    'category',
                    'tags',
                ])
                ->when($request->category, function ($query) use ($request) {

                    $query->whereHas('category', function ($q) use ($request) {
                        $q->where('slug', $request->category);
                    });

                })
                ->latest('published_at')
                ->paginate(9);

            $featuredPosts = Post::published()
                ->featured()
                ->with([
                    'author',
                    'category',
                    'tags',
                ])
                ->latest('published_at')
                ->take(3)
                ->get();

            $categories = Category::withCount([
                    'posts' => function ($query) {
                        $query->published();
                    }
                ])
                ->orderBy('name')
                ->get();

            $schema = $this->schemaService->blogIndex();

            return view('blog.index', compact(
                'posts',
                'featuredPosts',
                'categories',
                'schema',
                'locale'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | Localized Blog
        |--------------------------------------------------------------------------
        |
        | A post is available in a locale only when a matching row exists
        | in post_translations.
        |
        */

        $posts = Post::published()
            ->hasTranslation($locale)
            ->with([
                'author',
                'tags',

                'translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },

                'category',

                'category.translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
            ])
            ->when($request->category, function ($query) use ($request, $locale) {

                $query->whereHas(
                    'category.translations',
                    function ($q) use ($request, $locale) {
                        $q->where('locale', $locale)
                            ->where('slug', $request->category);
                    }
                );

            })
            ->latest('published_at')
            ->paginate(9);

        $featuredPosts = Post::published()
            ->featured()
            ->hasTranslation($locale)
            ->with([
                'author',
                'tags',

                'translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },

                'category',

                'category.translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
            ])
            ->latest('published_at')
            ->take(3)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Localized Categories
        |--------------------------------------------------------------------------
        |
        | Only categories having a translation for the current locale are
        | available on the localized blog.
        |
        | Their post count also includes only published posts having a
        | translation for the same locale.
        |
        */

        $categories = Category::whereHas(
                'translations',
                function ($query) use ($locale) {
                    $query->where('locale', $locale);
                }
            )
            ->with([
                'translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
            ])
            ->withCount([
                'posts' => function ($query) use ($locale) {
                    $query->published()
                        ->hasTranslation($locale);
                }
            ])
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Schema
        |--------------------------------------------------------------------------
        |
        | We are not adding localized blog SEO/hreflang/schema yet.
        | That comes after the localized content layer is verified.
        |
        */

        $schema = null;

        return view('blog.index', compact(
            'posts',
            'featuredPosts',
            'categories',
            'schema',
            'locale'
        ));
    }

    /**
     * Single Blog Post
     */
    public function show(Request $request)
    {
        $locale = app()->getLocale();
    
        /*
        |--------------------------------------------------------------------------
        | Resolve Slug
        |--------------------------------------------------------------------------
        |
        | English route:
        |   /blog/{slug}
        |
        | Localized route:
        |   /{locale}/blog/{slug}
        |
        | Reading the slug directly from the route prevents the locale parameter
        | from ever being confused with the article slug.
        |
        */
    
        $slug = $request->route('slug');
    
        if (! is_string($slug) || $slug === '') {
            abort(404);
        }
    
        /*
        |--------------------------------------------------------------------------
        | English Article
        |--------------------------------------------------------------------------
        */
    
        if ($locale === 'en') {
    
            $post = Post::published()
                ->with([
                    'author',
                    'category',
                    'tags',
                    'blocks',
                ])
                ->where('slug', $slug)
                ->firstOrFail();
    
            $post->increment('views');
    
            $relatedPosts = Post::published()
                ->where('id', '!=', $post->id)
                ->where('category_id', $post->category_id)
                ->latest('published_at')
                ->take(4)
                ->get();
    
            $schema = $this->schemaService->blogPost($post);
    
            return view('blog.show', compact(
                'post',
                'relatedPosts',
                'schema',
                'locale'
            ));
        }
    
        /*
        |--------------------------------------------------------------------------
        | Localized Article
        |--------------------------------------------------------------------------
        |
        | The localized slug must exist in post_translations for the active
        | locale. The parent English post must also be published.
        |
        */
    
        $postTranslation = PostTranslation::where('locale', $locale)
            ->where('slug', $slug)
            ->whereHas('post', function ($query) {
                $query->published();
            })
            ->with([
                'post.author',
                'post.tags',
                'post.category',
    
                'post.category.translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
    
                'post.blocks',
    
                'post.blocks.translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
            ])
            ->firstOrFail();
    
        $post = $postTranslation->post;
    
        $post->increment('views');
    
        /*
        |--------------------------------------------------------------------------
        | Related Localized Posts
        |--------------------------------------------------------------------------
        */
    
        $relatedPosts = Post::published()
            ->hasTranslation($locale)
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->with([
                'translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
    
                'category.translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
            ])
            ->latest('published_at')
            ->take(4)
            ->get();
    
        /*
        |--------------------------------------------------------------------------
        | Schema
        |--------------------------------------------------------------------------
        |
        | Localized article schema will be added after localized article
        | rendering has been fully verified.
        |
        */
    
        $schema = $this->schemaService->blogPost($post);
    
        return view('blog.show', compact(
            'post',
            'postTranslation',
            'relatedPosts',
            'schema',
            'locale'
        ));
    }
}