<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserMailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_mails', function (Blueprint $table) {
            $table->id();
            $table->string('fromName');
            $table->string('fromEmail');
            $table->unsignedInteger('user_id');
            $table->json('emails');
            $table->string('subject');
            $table->text('body');
            $table->string('type');
            $table->string('replyto');
            $table->string('pixel')->unique()->nullable();
            $table->boolean('is_track');
            $table->text('ip_address')->nullable();
            $table->text('HTTP_USER_AGENT')->nullable();
            $table->string('REQUEST_TIME')->nullable();
            $table->integer('views')->default(0);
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
        Schema::dropIfExists('user_mails');
    }
}
