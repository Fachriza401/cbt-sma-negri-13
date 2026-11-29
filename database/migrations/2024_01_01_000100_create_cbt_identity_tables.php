<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('name');
            $table->string('assigned_subject')->nullable();
            $table->json('supervision_classes')->nullable();
            $table->json('supervision_subjects')->nullable();
            $table->boolean('allow_cross_subject_unlock')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique();
            $table->string('username')->unique();
            $table->string('password');
            $table->text('card_password_enc')->nullable();
            $table->string('name');
            $table->string('class_name')->index();
            $table->string('grade_band', 2)->index();
            $table->string('exam_card_number')->unique();
            $table->string('room_name')->nullable()->index();
            $table->string('seat_number')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('students');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('admins');
    }
};
