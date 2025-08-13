<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attending extends Model
{
    use HasFactory;
    protected $table = 'attendings';

    protected $fillable = [

         'user_id',
         'event_id',
        'num_tickets'

    ];
   public function user(){

    return $this->belongsTo('App\Models\User');
   }

   public function event(){
    return $this->belongsTo('App\Models\Event');
   }

}
