<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\Technology;
use App\Models\Business;
use App\Models\Sport;
use App\Models\Entertainment;
use App\Models\image;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
class DashboardController extends Controller
{
    //
    public function index(){
        $posts = Posts::get();
        $sport = Sport::get();
        $technology=Technology::get();
        $business=Business::get();
        return view('dashboard.index', compact('posts','technology','business'));
    }

    public function display(){
        $posts = Posts::get();
        $sport = Sport::get();
        $technology=Technology::get();
        $business=Business::get();
        return view('dashboard.main', compact('posts','technology','business'));
    }
    public function test(){
       
        $posts = Posts::get();
        $sport = Sport::get();
        $sliders = image::get();
        $posts = Posts::simplePaginate(4);
        $technology = Technology::get();
        $entertainment=Entertainment::get();
        $business=Business::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('common',
        compact('sliders','posts','technology','business','mytime','sport','entertainment'));
    }
    
    
}
