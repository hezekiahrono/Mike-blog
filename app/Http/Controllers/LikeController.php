<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use App\Models\Event;

class LikeController extends Controller
{
    //
    public function toggle(Event $event){

        $user = auth()->user();

        if($event -> isLikedBy($user)){
            $event -> likes()->where('user_id', $user->id)->delete();
        } else{
            $event->likes()->create(['user_id' => $user->id]);
        }

        return back();

    }

}
