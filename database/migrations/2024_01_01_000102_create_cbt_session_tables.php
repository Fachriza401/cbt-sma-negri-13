<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['active', 'locked', 'submitted'])->default('active')->index();
            $table->unsignedInteger('session_epoch')->default(1);
            $table->string('active_socket_token')->nullable();
            $table->string('device_id')->nullable();
            $table->string('device_platform')->nullable();
            $table->string('user_agent_summary')->nullable();
            $table->json('question_order')->nullable();
            $table->json('option_orders')->nullable();
            $table->json('flagged_question_ids')->nullable();
            $table->unsignedInteger('current_question_index')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamp('locked_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->boolean('is_connected')->default(false);
            $table->timestamp('last_heartbeat_at')->nullable()->index();
            $table->string('lock_reason')->nullable();
            $table->unsignedInteger('score')->nullable();
            $table->unsignedInteger('correct_count')->nullable();
            $table->unsignedInteger('total_questions')->default(0);
            $table->timestamps();

            $table->unique(['exam_id', 'student_id']);
        });

        Schema::create('session_answers', function (Blueprint $table) {
            $table->id();
            $table->uuid('exam_session_id');
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->string('selected_option_id');
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->foreign('exam_session_id')->references('id')->on('exam_sessions')->cascadeOnDelete();
            $table->unique(['exam_session_id', 'question_id']);
        });

        Schema::create('session_violations', function (Blueprint $table) {
            $table->id();
            $table->uuid('exam_session_id');
            $table->string('type');
            $table->text('detail')->nullable();
            $table->string('device_platform')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();

            $table->foreign('exam_session_id')->references('id')->on('exam_sessions')->cascadeOnDelete();
            $table->index(['exam_session_id', 'occurred_at']);
        });

        Schema::create('realtime_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('severity')->default('info');
            $table->string('title');
            $table->text('message')->nullable();
            $table->uuid('exam_session_id')->nullable();
            $table->foreignId('exam_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('student_name')->nullable();
            $table->string('class_name')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->foreign('exam_session_id')->references('id')->on('exam_sessions')->cascadeOnDelete();
            $table->index(['is_read', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realtime_notifications');
        Schema::dropIfExists('session_violations');
        Schema::dropIfExists('session_answers');
        Schema::dropIfExists('exam_sessions');
    }
};
