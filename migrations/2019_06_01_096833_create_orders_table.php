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

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owner_id')->index();
            $table->foreign('owner_id')->references('id')->on('users');
            $table->unsignedBigInteger('collection_id')->index();
            $table->foreign('collection_id')->references('id')->on('collections');
            $table->unsignedBigInteger('botregister_id')->index();
            $table->string('order_for', 40)->index(); 
            $table->unsignedBigInteger('share')->index();
            $table->integer('term')->index();
            $table->tinyInteger('status');
            $table->text('comment');
            $table->string('name');
            $table->string('phone');
            $table->tinyInteger('gender');
            $table->bigInteger('call_time');
            $table->integer('count');
            $table->bigInteger('price');
            $table->boolean('payment_editable');
            $table->tinyInteger('payment_type');
            $table->tinyInteger('payment_status');
            $table->string('payment_transaction_number');
            $table->string('payment_receipt_number');
            $table->string('payment_card_number');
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
        Schema::dropIfExists('orders');
    }
}
