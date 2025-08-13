<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entertainment;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class EntertainmentController extends Controller
{
    //
    public function index(){
        $posts = Entertainment::get();
        $posts = Entertainment::simplePaginate(6);
        $title="it is working";
        return view('entertainment.index', compact('posts','title'));
    }
    public function category(){
        $posts = Entertainment::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Entertainment::simplePaginate(4);
        return view('entertainment.category', compact('posts','mytime'));
    }
    public function display(){
        
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('welcome', compact('business','mytime'));
    }
    public function create(){
        return view('entertainment.create');
    }
    public function edit(int $id){
        $post = Entertainment::findOrFail($id);
        return view('entertainment.edit', compact('post'));
    }
    public function show(int $id){
        $post = Entertainment::findOrFail($id);
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Entertainment::simplePaginate(2);
        return view('entertainment.show', compact('post','mytime','posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ent_type' => 'required',
            'description' => 'required',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $post = new Entertainment();
        $post->ent_type = $request->ent_type;
        $post->description = $request->description;
        $post->link = $request->link;
        $post->image = 'images/'.$imageName;
        $post->save();
        return redirect('/entertainment')->with('status', 'posted successfully.');
    }

    public function update(Request $request, int $id){

        $request->validate([

            'ent_type' => 'required|max:255|string',
            'description' => 'required',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

        ]);

       $post = Entertainment::findOrFail($id);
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
            'ent_type' => $request->ent_type,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $path.$filename,

         
        ]);
        return redirect('/entertainment')->with('status', ' updated successfully.');
    }
    public function destroy(int $id){
        $post = Entertainment::findOrFail($id);
        if(File::exists($post->image)){
            File::delete($post->image);
         }
        $post->delete();
        return redirect('/entertainment')->with('status', 'deleted successfully.');
    
    }
}
