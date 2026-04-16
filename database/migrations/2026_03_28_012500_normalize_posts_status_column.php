<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('posts') || ! Schema::hasColumn('posts', 'status')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM posts LIKE 'status'");

        if (! $column || ! str_starts_with(strtolower($column->Type), 'tinyint')) {
            return;
        }

        DB::statement("ALTER TABLE posts MODIFY status VARCHAR(255) NOT NULL DEFAULT 'published'");
        DB::statement("
            UPDATE posts
            SET status = CASE
                WHEN status IN ('1', 1) THEN 'published'
                WHEN status IN ('0', 0) THEN 'draft'
                WHEN status IS NULL OR status = '' THEN 'published'
                ELSE status
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('posts') || ! Schema::hasColumn('posts', 'status')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM posts LIKE 'status'");

        if (! $column || ! str_starts_with(strtolower($column->Type), 'varchar')) {
            return;
        }

        DB::statement("
            UPDATE posts
            SET status = CASE
                WHEN status = 'published' THEN '1'
                ELSE '0'
            END
        ");
        DB::statement("ALTER TABLE posts MODIFY status TINYINT(1) NOT NULL DEFAULT 1");
    }
};
