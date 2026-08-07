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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('employee_number');
            $table->string('unit');
            $table->string('email');
            $table->foreignId('problem_id')
                ->constrained('problems', 'id')
                ->onUpdate('cascade');
            $table->string('description')->nullable();
            $table->foreignId('status_id')
                ->constrained('status', 'id')
                ->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
