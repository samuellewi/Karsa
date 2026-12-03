<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('forum_id')
                ->constrained('forums')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('role', 20)->default('member');

            $table->timestamps();

            $table->unique(['forum_id', 'user_id']);
        });

        DB::statement("
            ALTER TABLE forum_members
            ADD CONSTRAINT forum_members_role_check
            CHECK (role IN ('owner', 'moderator', 'member'))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_members');
    }
};