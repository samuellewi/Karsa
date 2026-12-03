<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_votes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('post_id')
                ->constrained('posts')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->smallInteger('vote');

            $table->timestamps();

            $table->unique(['post_id', 'user_id']);
        });

        DB::statement("
            ALTER TABLE post_votes
            ADD CONSTRAINT post_votes_vote_check
            CHECK (vote IN (-1, 1))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('post_votes');
    }
};