<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\SavedEvent;

class SaveEventController extends Controller
{
    //
    public function toggle(Event $event){

        $user = auth()->user();

        if($event -> isSavedBy($user)){
            $event -> savedevent()->where('user_id', $user->id)->delete();
        } else{
            $event->savedevent()->create(['user_id' => $user->id]);
            
        }

        return back();

    }
}
