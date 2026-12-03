
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');

            $table->text('description');

            $table->string('category');

            $table->json('skills')->nullable();

            $table->integer('max_members')->default(5);

            $table->string('status')->default('recruiting');

            $table->string('thumbnail')->nullable();

            $table->timestamps();
        });

        DB::statement('
            ALTER TABLE projects
            ADD CONSTRAINT projects_max_members_check
            CHECK (max_members BETWEEN 1 AND 10)
        ');

        DB::statement('ALTER TABLE projects ENABLE ROW LEVEL SECURITY');
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
