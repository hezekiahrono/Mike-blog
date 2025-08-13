<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Technology;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
class TechnologyController extends Controller
{
    //
    public function index(){
        $posts = Technology::get();
        $posts = Technology::simplePaginate(4);
        $title="it is working";
        return view('technology.index', compact('posts','title'));
    }
    public function category(){
        $posts = Technology::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Technology::simplePaginate(4);
        return view('technology.category', compact('posts','mytime'));
    }
    public function display(){
        $technology = Technology::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('welcome', compact('technology','mytime'));
    }
    public function create(){
        return view('technology.create');
    }
    public function edit(int $id){
        $post = Technology::findOrFail($id);
        return view('technology.edit', compact('post'));
    }
    public function show(int $id){
        $post = Technology::findOrFail($id);
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Technology::simplePaginate(2);
        return view('technology.show', compact('post','mytime', 'posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_type' => 'required',
            'description' => 'required',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $post = new Technology();
        $post->business_type = $request->business_type;
        $post->description = $request->description;
        $post->link = $request->link;
        $post->image = 'images/'.$imageName;
        $post->save();
        error_log($post);
        return redirect('/technology')->with('status', 'posted successfully.');

    }

    public function update(Request $request, int $id){

        $request->validate([

            'business_type' => 'required|max:255|string',
            'description' => 'required|string',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

        ]);

       $post = Technology::findOrFail($id);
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
            'business_type' => $request->business_type,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $path.$filename,

         
        ]);
        return redirect('/technology')->with('status', ' updated successfully.');
    }
    public function destroy(int $id){
        $post = Technology::findOrFail($id);
        if(File::exists($post->image)){
            File::delete($post->image);
         }
        $post->delete();
        return redirect('/technology')->with('status', 'deleted successfully.');
    
    }
}
