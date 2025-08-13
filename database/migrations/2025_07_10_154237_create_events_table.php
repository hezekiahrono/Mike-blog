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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
             $table->string('slug')->unique();
             $table->longText('description');
             $table->date('start_date');
              $table->date('stop_date');
              $table->string('image');
              $table->string('address');
              $table->integer('num_tickets');

               $table->unsignedBigInteger('country_id')->nullable();
                $table->foreign('country_id')
            ->references('id')->on('countries')
            ->onDelete('cascade');

                $table->unsignedBigInteger('user_id')->nullable();
                $table->foreign('user_id')
            ->references('id')->on('users')
            ->onDelete('cascade');

                 $table->unsignedBigInteger('city_id')->nullable();
                  $table->foreign('city_id')
            ->references('id')->on('cities')
            ->onDelete('cascade');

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
        Schema::dropIfExists('events');
    }
};
