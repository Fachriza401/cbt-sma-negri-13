<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique();
            $table->string('title');
            $table->string('subject');
            $table->string('grade_level', 2)->nullable();
            $table->json('target_classes')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(90);
            $table->unsignedSmallInteger('max_violations')->default(3);
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft')->index();
            $table->date('scheduled_date')->nullable()->index();
            $table->unsignedSmallInteger('schedule_order')->default(1);
            $table->string('proctor_name')->nullable();
            $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);
            $table->boolean('show_result_immediately')->default(true);
            $table->timestamps();

            $table->index(['scheduled_date', 'schedule_order']);
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->string('subject_topic')->nullable();
            $table->text('prompt');
            $table->string('image_path')->nullable();
            $table->string('image_caption')->nullable();
            $table->json('options');
            $table->string('correct_option_id');
            $table->unsignedInteger('weight')->default(1);
            $table->text('explanation')->nullable();
            $table->unsignedInteger('order_index')->default(0);
            $table->timestamps();

            $table->index(['exam_id', 'order_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
        Schema::dropIfExists('exams');
    }
};
