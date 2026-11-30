<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_block_translations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('post_block_id')
                ->constrained('post_blocks')
                ->cascadeOnDelete();

            $table->string('locale', 10);

            $table->longText('content')->nullable();

            $table->string('image_alt')->nullable();

            $table->timestamps();

            $table->unique(
                ['post_block_id', 'locale'],
                'post_block_translations_block_locale_unique'
            );

            $table->index('locale');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_block_translations');
    }
};