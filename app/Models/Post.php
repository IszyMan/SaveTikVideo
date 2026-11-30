<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
    
        'title',
        'slug',
        'excerpt',
    
        'meta_title',
        'meta_description',
        'meta_keywords',
    
        'featured_image',
        'featured_image_alt',
        'featured_image_credit',
    
        'featured',
        'status',
        'views',
        'comment_count',
        'published_at',
    ];

    protected $casts = [

        'featured' => 'boolean',

        'published_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function viewsHistory(): HasMany
    {
        return $this->hasMany(PostView::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(PostBlock::class)
            ->orderBy('sort_order');
    }
    
    public function translations(): HasMany
    {
        return $this->hasMany(PostTranslation::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }
    
    
    
    public function scopeHasTranslation(
        Builder $query,
        string $locale
    ): Builder {
        return $query->whereHas(
            'translations',
            function (Builder $translationQuery) use ($locale) {
                $translationQuery->where('locale', $locale);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getReadingTimeAttribute(): int
    {
        $text = $this->blocks
            ->where('type', 'paragraph')
            ->pluck('content')
            ->implode(' ');

        return max(
            1,
            ceil(str_word_count(strip_tags($text)) / 200)
        );
    }
}