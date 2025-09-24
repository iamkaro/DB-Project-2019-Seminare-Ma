<?php

/*! 
 * I am Karo  😊👍 
 * 
 * Contact me:  
 *     https://www.karo.link/ 
 *     https://github.com/iamkaro
 *     https://www.linkedin.com/in/iamkaro  
 * 
 * DataBase section of Seminare-Ma project 
 * https://github.com/iamkaro/DB-Project-2019-Seminare-Ma.git
 * Copyright © 2019 developed. 
 */



use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSeminarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seminars', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owner_id')->index();
            $table->foreign('owner_id')->references('id')->on('users');
            $table->unsignedBigInteger('collection_id')->index();
            $table->foreign('collection_id')->references('id')->on('collections');
            $table->string('name');
            $table->string('bot_username', 64)->index();
            $table->string('bot_token', 128)->index();
            $table->unsignedBigInteger('poster_id')->index();
            $table->foreign('poster_id')->references('id')->on('files');
            $table->text('description');
            $table->string('link');
            $table->text('videos');
            $table->text('comments');
            $table->bigInteger('price'); 
            $table->integer('count');
            $table->integer('term');
            $table->boolean('running');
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
        Schema::dropIfExists('seminars');
    }
}
