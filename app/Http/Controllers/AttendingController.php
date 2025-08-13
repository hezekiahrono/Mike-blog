<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class AttendingController extends Controller
{
    //
     public function toggle(Event $event){

        $user = auth()->user();

        if($event -> isAttendeddBy($user)){
            $event -> attendants()->where('user_id', $user->id)->delete();
        } else{
            $event->attendants()->create(['user_id' => $user->id,
            'num_tickets' =>1
        ]);
        }

        return back();

    }
}
