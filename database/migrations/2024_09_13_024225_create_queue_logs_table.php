<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQueueLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('queue_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id'); 
            $table->unsignedBigInteger('current_status'); 
            $table->string('description'); 
            $table->timestamp('changed_at')->useCurrent(); 
            $table->unsignedBigInteger('changed_by')->nullable(); 

            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade'); 
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('cascade'); 
            $table->foreign('current_status')->references('id')->on('status');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('queue_logs');
    }
}

