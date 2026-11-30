<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update ENUM values
        DB::statement("
            ALTER TABLE post_blocks
            MODIFY COLUMN type
            ENUM('heading','paragraph','image','youtube')
            NOT NULL
        ");

        // Add image column if it doesn't exist
        Schema::table('post_blocks', function ($table) {
            if (!Schema::hasColumn('post_blocks', 'image')) {
                $table->string('image')->nullable()->after('content');
            }
        });
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE post_blocks
            MODIFY COLUMN type
            ENUM('paragraph','image','youtube')
            NOT NULL
        ");

        Schema::table('post_blocks', function ($table) {
            if (Schema::hasColumn('post_blocks', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
};