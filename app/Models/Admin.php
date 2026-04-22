<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Foundation\Auth\User as AuthenticatableUser;

class Admin extends AuthenticatableUser implements AuthenticatableContract
{
    use Authenticatable;

    protected $fillable = [
        'email',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
