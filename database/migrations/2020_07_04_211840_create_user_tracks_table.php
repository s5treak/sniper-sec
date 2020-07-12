<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserTracksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_tracks', function (Blueprint $table) {
            $table->id();
            $table->text('ip_address');
            $table->text('HTTP_USER_AGENT');
            $table->text('REQUEST_TIME');
            $table->double('latitude' , 10,8);
            $table->double('longitude' , 10,8);
            $table->string('city');
            $table->string('url');
            $table->string('method');
            $table->string('region');
            $table->string('country');
            $table->string('country_code'); 
            $table->string('timezone');
            $table->integer('view');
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
        Schema::dropIfExists('user_tracks');
    }
}
