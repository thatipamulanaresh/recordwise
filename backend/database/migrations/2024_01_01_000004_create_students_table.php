<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id', 30)->unique(); // increased length to fit full ID format
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->string('full_name', 120);
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('class_grade', 10);
            $table->string('section', 5)->nullable();
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_phone', 15)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
