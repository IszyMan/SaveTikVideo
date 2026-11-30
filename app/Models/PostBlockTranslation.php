<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostBlockTranslation extends Model
{
    protected $fillable = [
        'post_block_id',
        'locale',
        'content',
        'image_alt',
    ];

    public function block(): BelongsTo
    {
        return $this->belongsTo(
            PostBlock::class,
            'post_block_id'
        );
    }
}