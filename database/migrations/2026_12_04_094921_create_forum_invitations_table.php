<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_invitations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('forum_id')
                ->constrained('forums')
                ->cascadeOnDelete();

            $table->foreignId('invited_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('status', 20)
                ->default('pending');

            $table->timestamps();

            $table->unique(['forum_id', 'user_id']);

            $table->index(['user_id', 'status']);
            $table->index(['forum_id', 'status']);
        });

        DB::statement("
            ALTER TABLE forum_invitations
            ADD CONSTRAINT forum_invitations_status_check
            CHECK (status IN (
                'pending',
                'accepted',
                'declined',
                'cancelled'
            ))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_invitations');
    }
};
