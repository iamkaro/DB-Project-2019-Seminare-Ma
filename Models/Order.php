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



namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /**
     * The attributes that should be cast to native types.
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'owner_id' => 'integer',
        'collection_id' => 'integer',
        'botregister_id' => 'integer',
        'order_for' => 'string',
        'share' => 'integer',
        'term' => 'integer',
        'status' => 'integer',
        'comment' => 'string',
        'name' => 'string',
        'phone' => 'string',
        'gender' => 'integer',
        'call_time' => 'integer',
        'count' => 'integer',
        'price' => 'integer',
        'payment_editable' => 'boolean',
        'payment_type' => 'integer',
        'payment_status' => 'integer',
        'payment_transaction_number' => 'string',
        'payment_receipt_number' => 'string',
        'payment_card_number' => 'string',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];

}
