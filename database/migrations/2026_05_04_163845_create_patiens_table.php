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
        Schema::create('patiens', function (Blueprint $table) {
            $table->id();
            $table->string('patient_code');
            $table->string('name');
            $table->string('address');
            $table->date('birth_date');
            $table->string('gender');
            $table->string('phone');
            $table->string('religion');
            $table->string('education');
            $table->string('accupation');
            $table->string('national_id');
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patiens');
    }
};
