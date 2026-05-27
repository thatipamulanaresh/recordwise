<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('health_records')) {
            Schema::create('health_records', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
                $table->float('height_cm')->nullable();
                $table->float('weight_kg')->nullable();
                $table->float('bmi')->nullable();
                $table->string('vision_left')->nullable();
                $table->string('vision_right')->nullable();
                $table->string('hearing_left')->nullable();
                $table->string('hearing_right')->nullable();
                $table->string('dental_status')->nullable();
                $table->text('notes')->nullable();
                $table->date('visit_date')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
?>
