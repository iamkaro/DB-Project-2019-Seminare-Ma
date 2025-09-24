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

class Botregister extends Model
{
    /**
     * The attributes that should be cast to native types.
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'owner_id' => 'integer',
        'collection_id' => 'integer',
        'member_id' => 'integer',
        'bot' => 'string',
        'is_blocked' => 'boolean',
        'data' => 'string',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];
    
}
