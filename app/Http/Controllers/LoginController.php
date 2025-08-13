<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Posts;
use App\Models\image;
use App\Models\Business;
use App\Models\Entertainment;
use App\Models\Technology;
use App\Models\Sport;

class LoginController extends Controller
{
    //
    function index(){
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Posts::get();
        $sliders = image::get();
        $business = Business::get();
        $technology = Technology::get();
        $entertainment=Entertainment::get();
        $sport = Sport::get();
        return view('login',compact('mytime','posts','sliders','business',
        'entertainment','technology','sport'));
    }
    function registration(){
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Posts::get();
        $sliders = image::get();
        $business = Business::get();
        $technology = Technology::get();
        $entertainment=Entertainment::get();
        $sport = Sport::get();
        return view('registration'
        ,compact('mytime','posts','sliders','business',
        'entertainment','technology','sport')
    );

    }
    function validate_registration(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'

        ]);
        $data = $request->all();
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])

        ]);
        return redirect('login')->with('success','registration successful');

    }
    function validate_login(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required|min:6'

        ]);
        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){

            return redirect('admin');

        }
        return redirect('/')->with('success', 'Log in details are not valid');

    }
    function dashboard(){
        if(Auth::check()){
            return view('admin.index');
        }
        return redirect('/')->with('success', 'you are not allowed access');
    }
    function logout(){
        Session::flush();
        Auth::logout();
        return redirect('/');

    }
    function test(){
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Posts::get();
        $sliders = image::get();
        $business = Business::get();
        $technology = Technology::get();
        $entertainment=Entertainment::get();
        $sport = Sport::get();
        return view('share',compact('mytime','posts','sliders','business',
        'entertainment','technology','sport'));
    }
}
