<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attendings', function (Blueprint $table) {
            $table->id();

             $table->unsignedBigInteger('user_id')->nullable();
             $table->foreign('user_id')
            ->references('id')->on('users')
            ->onDelete('cascade');

$table->unsignedBigInteger('event_id')->nullable();
             $table->foreign('event_id')
            ->references('id')->on('events')
            ->onDelete('cascade');

            $table->integer('num_tickets');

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
        Schema::dropIfExists('attendings');
    }
};
