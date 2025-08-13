<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Event;
class StoreCommentController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function __invoke(Request $request, $id)
    // {
    //     //
    // }

    public function store(Request $request, Event $event){

        $data = $request->validate([

            'content' => 'required|string|max:500'

        ]);
        $event->comments()->create([

            'user_id' => auth()->id(),
            'content' =>$data['content']

        ]);
       

        return back();

    }
     public function show($id)
    {
        $post = Event::with('comments')->findOrFail($id); // Eager load comments
        return view('events.show', compact('post'));
    }
}
