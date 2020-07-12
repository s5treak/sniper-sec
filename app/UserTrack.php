<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserTrack extends Model
{
    protected $guarded = ['id']; 
	protected $table = 'user_tracks';
	
}
