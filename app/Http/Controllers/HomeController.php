<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Posts;
use App\Models\Technology;
use App\Models\Business;
use App\Models\Sport;
use App\Models\Entertainment;
use App\Models\image;
use App\Models\User;
use App\Models\Event;
use App\Models\Like;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $users=User::all();
        $posts=Posts::all();
         $ent=Entertainment::all();
          $sport=Sport::all();
            $bus=Business::all();
            $tech=Technology::all();
             $event=Event::all();
             $likes=Like::all();


        
        return view('home', compact('users', 'posts','ent','sport','bus','tech','event','likes'));
    }
   
}
