<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('question');
            $table->text('answer');
            $table->smallInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['category', 'is_published', 'sort']);
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // news, announcement
            $table->string('title');
            $table->string('slug');
            $table->text('body');
            $table->foreignId('office_id')->nullable()->constrained('offices')->onDelete('set null');
            $table->timestampTz('published_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['type', 'published_at']);
        });

        DB::statement("ALTER TABLE posts ADD CONSTRAINT posts_type_check CHECK (type IN ('news', 'announcement'))");
        DB::statement('CREATE UNIQUE INDEX posts_slug_unique ON posts (slug) WHERE deleted_at IS NULL');

        Schema::create('canned_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('office_id')->nullable()->constrained('offices')->onDelete('cascade');
            $table->string('title');
            $table->text('body');
            $table->timestampsTz();

            $table->index('office_id');
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->jsonb('value');
            $table->timestampsTz();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->jsonb('changes')->nullable();
            $table->string('ip_hash')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->index('action');
            $table->index(['subject_type', 'subject_id']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('canned_responses');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('faqs');
    }
};
