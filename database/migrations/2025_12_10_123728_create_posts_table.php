<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add missing columns to an existing legacy posts table.
     */
    private function addMissingColumns(Blueprint $table): void
    {
        if (! Schema::hasColumn('posts', 'subtitle')) {
            $table->string('subtitle')->nullable()->after('slug');
        }

        if (! Schema::hasColumn('posts', 'short_description')) {
            $table->text('short_description')->nullable()->after('subtitle');
        }

        if (! Schema::hasColumn('posts', 'meta_title')) {
            $table->string('meta_title')->nullable()->after('content');
        }

        if (! Schema::hasColumn('posts', 'meta_description')) {
            $table->text('meta_description')->nullable()->after('meta_title');
        }

        if (! Schema::hasColumn('posts', 'keywords')) {
            $table->string('keywords')->nullable()->after('meta_description');
        }

        if (! Schema::hasColumn('posts', 'author')) {
            $table->string('author')->nullable()->after('keywords');
        }

        if (! Schema::hasColumn('posts', 'featured_image')) {
            $table->string('featured_image')->nullable()->after('author');
        }

        if (! Schema::hasColumn('posts', 'published_at')) {
            $table->timestamp('published_at')->nullable()->after('status');
        }
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('subtitle')->nullable();
                $table->text('short_description')->nullable();
                $table->longText('content');

                // SEO fields
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('keywords')->nullable(); // comma-separated

                // Extra
                $table->string('author')->nullable();
                $table->string('featured_image')->nullable(); // path in storage
                $table->string('status')->default('published'); // draft / published
                $table->timestamp('published_at')->nullable();

                $table->timestamps();
            });

            return;
        }

        Schema::table('posts', function (Blueprint $table) {
            $this->addMissingColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
