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

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    public function collections()
    {
        return $this->hasMany('App\Collection', 'owner_id', 'id');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        /*'name', 'email', 'password',*/
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'family' => 'string',
        'cellphone' => 'string',
        'cellphone_verified' => 'boolean',
        'username' => 'string',
        'password' => 'string',
        'login_errors' => 'integer',
        'usable' => 'boolean',
        'setting' => 'string',
        'remember_token' => 'string',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];

}
