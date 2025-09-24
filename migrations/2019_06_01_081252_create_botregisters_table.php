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

class CreateBotregistersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('botregisters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owner_id')->index();
            $table->foreign('owner_id')->references('id')->on('users');
            $table->unsignedBigInteger('collection_id')->index();
            $table->foreign('collection_id')->references('id')->on('collections');
            $table->unsignedBigInteger('member_id')->index();
            $table->foreign('member_id')->references('id')->on('members');
            $table->string('bot', 40)->index();
            $table->unique(['member_id', 'bot']);
            $table->boolean('is_blocked')->index();
            $table->text('data');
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
        Schema::dropIfExists('botregisters');
    }
}
