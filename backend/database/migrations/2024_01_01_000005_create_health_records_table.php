<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('hospital_visit_date');
            $table->decimal('height_cm', 5, 1)->nullable();
            $table->decimal('weight_kg', 5, 1)->nullable();
            $table->decimal('bmi', 4, 1)->nullable();
            $table->string('vision_left', 20)->nullable();
            $table->string('vision_right', 20)->nullable();
            $table->enum('hearing_left', ['normal', 'mild_loss', 'moderate_loss', 'severe_loss'])->nullable();
            $table->enum('hearing_right', ['normal', 'mild_loss', 'moderate_loss', 'severe_loss'])->nullable();
            $table->enum('dental_status', ['healthy', 'cavities', 'treated', 'referred'])->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->text('medical_notes')->nullable();
            $table->foreignId('entered_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
