<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;
     protected $table = 'likes';

      protected $fillable=[

      'user_id',
      'event_id'


     ];
     
      public function user(){
        return $this->belongTo('App\Models\User');
     }
      public function event(){
        return $this->belongsTo('App\Models\Event');
     }
}



