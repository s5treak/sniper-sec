<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserMail extends Model
{
    protected $guarded = ['id'];

    protected $table = 'user_mails';

    protected $casts = [
        'emails' => 'array'
    ];
}
