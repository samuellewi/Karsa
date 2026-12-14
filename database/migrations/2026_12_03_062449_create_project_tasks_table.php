
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_tasks', function (Blueprint $table) {

            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title', 255);

            $table->text('description')->nullable();

            $table->string('priority', 20)
                ->default('medium');

            $table->string('status', 20)
                ->default('todo');

            $table->date('due_date')->nullable();

            $table->timestamps();

            $table->index(['project_id', 'status']);
            $table->index('assigned_to');
            $table->index('created_by');

        });

        // Priority Validation
        DB::statement("
            ALTER TABLE public.project_tasks
            ADD CONSTRAINT project_tasks_priority_check
            CHECK (priority IN ('low', 'medium', 'high'))
        ");

        // Status Validation
        DB::statement("
            ALTER TABLE public.project_tasks
            ADD CONSTRAINT project_tasks_status_check
            CHECK (status IN ('todo', 'in_progress', 'done'))
        ");

        // Enable Row Level Security
        DB::statement(
            'ALTER TABLE public.project_tasks ENABLE ROW LEVEL SECURITY'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('project_tasks');
    }
};
