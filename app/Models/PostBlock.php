<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostBlock extends Model
{
    protected $fillable = [
        
        'post_id',
        'type',
        'content',
        'image',
        'image_alt',
        'photo_credit',
        'sort_order',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
    
    public function translations(): HasMany
    {
        return $this->hasMany(
            PostBlockTranslation::class,
            'post_block_id'
        );
    }
}