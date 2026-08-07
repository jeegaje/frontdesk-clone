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
        Schema::create('missed_calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')
                ->constrained('services', 'id')
                ->onUpdate('cascade');
            $table->integer('total_call');
            $table->boolean('is_confirmed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missed_calls');
    }
};
