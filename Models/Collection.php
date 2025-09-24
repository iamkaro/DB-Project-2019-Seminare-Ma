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

class Collection extends Model
{
    /**
     * The attributes that should be cast to native types.
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'owner_id' => 'integer',
        'name' => 'string',
        'phone' => 'string',
        'bot_username' => 'string',
        'bot_token' => 'string',
        'contact_us' => 'string',
        'seminars_after_boy_description' => 'string',
        'products_after_boy_description' => 'string',
        'webinars_after_boy_description' => 'string',
        'courses_after_boy_description' => 'string',
        'running' => 'boolean',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];


    public function owner()
    {
        return $this->belongsTo('App\User', 'owner_id', 'id');
    }

    public function courses()
    {
        return $this->hasMany('App\Course', 'collection_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Product', 'collection_id', 'id');
    }

    public function seminars()
    {
        return $this->hasMany('App\Seminar', 'collection_id', 'id');
    }

    public function webinars()
    {
        return $this->hasMany('App\Webinar', 'collection_id', 'id');
    }
}
