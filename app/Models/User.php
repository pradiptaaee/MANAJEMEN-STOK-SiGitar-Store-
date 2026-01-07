<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticable;

class User extends Authenticable

{
    protected $table = 'tb_user';
    protected $primaryKey = 'id_user';
    protected $fillable = ['nama_user', 'username', 'password', 'telpon', 'level', 'email'];
}
