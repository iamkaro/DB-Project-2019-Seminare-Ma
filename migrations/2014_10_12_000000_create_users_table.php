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

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string       ('name');
            $table->string       ('family');
            $table->string       ('cellphone', 32)->unique()->index();
            $table->boolean      ('cellphone_verified');
            $table->string       ('username', 64)->unique()->index();
            $table->string       ('password');
            $table->integer      ('login_errors');
            $table->boolean      ('usable');
            $table->text         ('setting');
            $table->rememberToken();
            $table->timestamps();
            //$table->string('email')->unique();
            //$table->timestamp('email_verified_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
