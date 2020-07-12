<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmailExtract extends Model
{   
    protected $guarded = ['id'];
    protected $table = 'email_extracts';

    protected $casts = [
        'emails' => 'array'
    ];
}
