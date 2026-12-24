<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('behavior_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('reported_by')->constrained('users')->onDelete('cascade');
            $table->date('report_date');
            $table->enum('behavior_type', ['positive', 'negative', 'neutral'])->default('neutral');
            $table->string('category'); // Kedisiplinan, Kerjasama, Inisiatif, dll
            $table->text('description');
            $table->integer('rating')->default(3); // 1-5 scale
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('behavior_reports');
    }
};
