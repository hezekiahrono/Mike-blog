<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SingleController extends Controller
{
    //
    public function index(Request $request){

        return view('single.single');
    }
}
