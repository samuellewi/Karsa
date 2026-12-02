<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forums', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('name', 100);
            $table->text('description');
            $table->string('category', 30);
            $table->string('icon', 50)->default('code');
            $table->string('visibility', 10)->default('public');

            $table->timestamps();
        });

        DB::statement("
            ALTER TABLE forums
            ADD CONSTRAINT forums_category_check
            CHECK (category IN (
                'academic',
                'technology',
                'business',
                'design',
                'others'
            ))
        ");

        DB::statement("
            ALTER TABLE forums
            ADD CONSTRAINT forums_visibility_check
            CHECK (visibility IN ('public', 'private'))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('forums');
    }
};