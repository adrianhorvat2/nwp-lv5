<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamps();

            $table->unique(['task_id', 'student_id']);
        });

        // Dodaj stupac za prihvaćenog studenta u tasks tablicu
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('accepted_student_id')->nullable()->constrained('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['accepted_student_id']);
            $table->dropColumn('accepted_student_id');
        });

        Schema::dropIfExists('task_applications');
    }
};
