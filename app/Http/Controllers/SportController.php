<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sport;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class SportController extends Controller
{
    //
    public function index(){
        $posts = Sport::get();
        $posts = Sport::simplePaginate(2);
        $title="it is working";
        return view('sport.index', compact('posts','title'));
    }
    public function category(){
        $posts = Sport::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Sport::simplePaginate(4);
        return view('sport.category', compact('posts','mytime'));
    }
    public function display(){
        $sport = Sport::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('welcome', compact('sport','mytime'));
    }
    public function create(){
        return view('sport.create');
    }
    public function edit(int $id){
        $post = Sport::findOrFail($id);
        return view('sport.edit', compact('post'));
    }
    public function show(int $id){
        $post = Sport::findOrFail($id);
        $mytime = Carbon::now();
         $posts = Sport::simplePaginate(4);
        $mytime->toDateTimeString();
        return view('sport.show', compact('post','mytime','posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sport_type' => 'required',
            'description' => 'required',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $post = new Sport();
        $post->sport_type = $request->sport_type;
        $post->description = $request->description;
        $post->link = $request->link;
        $post->image = 'images/'.$imageName;
        $post->save();
        return redirect('/sport')->with('status', 'posted successfully.');
    }

    public function update(Request $request, int $id){

        $request->validate([

            'sport_type' => 'required|max:255|string',
            'description' => 'required',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',

        ]);

       $post = Sport::findOrFail($id);
        if($request->has('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            $path='images/';
            $file->move($path, $filename);

            if(File::exists($post->image)){
               File::delete($post->image);
            }
        }
       
        $post->update([
            'sport_type' => $request->sport_type,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $path.$filename,

         
        ]);
        return redirect('/sport')->with('status', ' updated successfully.');
    }
    public function destroy(int $id){
        $post = Sport::findOrFail($id);
        if(File::exists($post->image)){
            File::delete($post->image);
         }
        $post->delete();
        return redirect('/sport')->with('status', 'deleted successfully.');
    
    }
}
