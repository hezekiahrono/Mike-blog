<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedEvent extends Model
{
    use HasFactory;
     protected $table = 'saved_events';

     protected $fillable=[

      'user_id',
      'event_id'


     ];
     
      public function user(){
        return $this->belongsTo('App\Models\User');
     }
      public function events(){
        return $this->belongTo('App\Models\Event');
     }
}
