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

class Webinar extends Model
{
    /**
     * The attributes that should be cast to native types.
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'owner_id' => 'integer',
        'collection_id' => 'integer',
        'name' => 'string',
        'bot_username' => 'string',
        'bot_token' => 'string',
        'poster_id' => 'integer',
        'description' => 'string',
        'link' => 'string',
        'videos' => 'string',
        'comments' => 'string',
        'price' => 'integer',
        'count' => 'integer',
        'term' => 'integer',
        'running' => 'boolean',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];


    public function collection()
    {
        return $this->belongsTo('App\Collection', 'collection_id', 'id');
    }
}
