<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Tag;
use App\Models\User;
class Event extends Model
{
    use HasFactory;
     protected $table = 'events';

     protected $fillable=[

        'title',
             'slug',
             'description',
             'start_time',
             'start_date',
              'stop_date',
              'image',
              'address',
              'num_tickets',
              'country_id',
               'user_id',
               'city_id'

     ];
     public function country(){
        return $this->belongsTo('App\Models\Country');
     }
      public function user(){
        return $this->belongsTo('App\Models\User');
     }
     public function attendants(){
        return $this->hasMany('App\Models\Attending');
     }
     public function comments(){
        return $this->hasMany('App\Models\Comment')->orderBy('created_at', 'desc');

     }
      public function likes(){
        return $this->hasMany('App\Models\Like');
     }
      public function savedevent(){
        return $this->hasMany('App\Models\SavedEvent');
     }
     public function city(){
        return $this->belongsTo('App\Models\City');
     }
      public function tags(){
        return $this->belongsToMany('App\Models\Tag');
     }
    public function hasTag($tag){
        return  $this->tags->contains($tag);
     }
     public function isLikedBy(User $user):bool
     {
      return $this->likes()->where('user_id', $user->id)->exists();
     }

      public function isSavedBy(User $user):bool
     {
      return $this->savedevent()->where('user_id', $user->id)->exists();
     }

       public function isAttendeddBy(User $user):bool
     {
      return $this->attendants()->where('user_id', $user->id)->exists();
     }


}
