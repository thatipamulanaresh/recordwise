<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('academic_year', 9);
            $table->tinyInteger('term');
            $table->string('subject', 60);
            $table->decimal('marks_scored', 5, 1);
            $table->decimal('marks_total', 5, 1);
            $table->string('grade', 5)->nullable();
            $table->smallInteger('attendance_days')->nullable();
            $table->smallInteger('total_school_days')->nullable();
            $table->text('teacher_comment')->nullable();
            $table->foreignId('entered_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['student_id','academic_year','term','subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_records');
    }
};
