<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_translations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('post_id')
                ->constrained('posts')
                ->cascadeOnDelete();

            $table->string('locale', 10);

            $table->string('title');

            $table->string('slug');

            $table->text('excerpt')->nullable();

            $table->string('meta_title')->nullable();

            $table->text('meta_description')->nullable();

            $table->text('meta_keywords')->nullable();

            $table->string('featured_image_alt')->nullable();

            $table->timestamps();

            $table->unique(
                ['post_id', 'locale'],
                'post_translations_post_locale_unique'
            );

            $table->unique(
                ['locale', 'slug'],
                'post_translations_locale_slug_unique'
            );

            $table->index('locale');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_translations');
    }
};