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

class Member extends Model
{
    /**
     * The attributes that should be cast to native types.
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'is_bot' => 'boolean',
        'is_accepted' => 'boolean',
        'first_name' => 'string',
        'last_name' => 'string',
        'username' => 'string',
        'phone_number' => 'string',
        'language_code' => 'string',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];

}
