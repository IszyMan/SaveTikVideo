<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostTranslation extends Model
{
    protected $fillable = [
        'post_id',
        'locale',
        'title',
        'slug',
        'excerpt',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'featured_image_alt',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}