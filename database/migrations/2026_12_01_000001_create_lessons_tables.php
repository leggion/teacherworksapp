<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->text('assignment_text')->nullable();
            $table->string('assignment_file')->nullable();
            $table->string('assignment_file_name')->nullable();
            $table->timestamp('opened_at')->nullable();  // когда показали QR
            $table->timestamp('closed_at')->nullable();  // когда закрыли отметку
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('device_id', 64);
            $table->string('ip', 45)->nullable();
            $table->timestamps();
            $table->unique(['lesson_id', 'user_id']);   // один студент — одна отметка за пару
            $table->unique(['lesson_id', 'device_id']); // одно устройство — одна отметка за пару
        });

        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('answer')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('grade')->nullable();
            $table->text('teacher_comment')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
            $table->unique(['lesson_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('lessons');
    }
};
