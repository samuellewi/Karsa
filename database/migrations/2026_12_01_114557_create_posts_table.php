<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('forum_id')
                ->nullable()
                ->constrained('forums')
                ->cascadeOnDelete();

            $table->string('title', 255);
            $table->string('category', 30);
            $table->text('content');

            $table->timestamps();
        });

        DB::statement("
            ALTER TABLE posts
            ADD CONSTRAINT posts_category_check
            CHECK (category IN (
                'question',
                'discussion',
                'sharing',
                'collaboration'
            ))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};