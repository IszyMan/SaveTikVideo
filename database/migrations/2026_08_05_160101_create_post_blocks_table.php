<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_blocks', function (Blueprint $table) {

            $table->id();

            $table->foreignId('post_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('type', [
                'heading',
                'paragraph',
                'image',
                'youtube',
            ]);

            $table->longText('content')->nullable();

            $table->string('image')->nullable();

            $table->string('photo_credit')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_blocks');
    }
};