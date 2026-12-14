
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_invitations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('invited_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('status', 30)
                ->default('pending_approval');

            $table->timestamps();

            $table->unique(['project_id', 'user_id']);

            $table->index(['user_id', 'status']);
            $table->index(['project_id', 'status']);
            $table->index(['invited_by', 'status']);
        });

        DB::statement("
            ALTER TABLE project_invitations
            ADD CONSTRAINT project_invitations_status_check
            CHECK (status IN (
                'pending_approval',
                'pending',
                'accepted',
                'declined',
                'rejected',
                'cancelled'
            ))
        ");

        DB::statement("
            ALTER TABLE project_invitations
            ENABLE ROW LEVEL SECURITY
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('project_invitations');
    }
};