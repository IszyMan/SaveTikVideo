<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_translations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('locale', 10);

            $table->string('name');

            $table->string('slug');

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(
                ['category_id', 'locale'],
                'category_translations_category_locale_unique'
            );

            $table->unique(
                ['locale', 'slug'],
                'category_translations_locale_slug_unique'
            );

            $table->index('locale');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_translations');
    }
};