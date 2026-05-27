<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('remarks_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->enum('category', ['commendation', 'discipline', 'academic', 'sports', 'co_curricular']);
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->date('date_of_event');
            $table->enum('level', ['school', 'district', 'state', 'national'])->nullable();
            $table->foreignId('entered_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('remarks_achievements');
    }
};
