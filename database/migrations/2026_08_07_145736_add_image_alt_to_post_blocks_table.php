<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('post_blocks', 'image_alt')) {
            Schema::table('post_blocks', function (Blueprint $table) {
                $table->string('image_alt')
                    ->nullable()
                    ->after('image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('post_blocks', 'image_alt')) {
            Schema::table('post_blocks', function (Blueprint $table) {
                $table->dropColumn('image_alt');
            });
        }
    }
};