<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\image;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
class ImageController extends Controller
{
    //
     //
     public function index(){
        $posts = image::get();
        $posts = image::simplePaginate(6);
        $title="it is working";
        return view('images.index', compact('posts','title'));
    }
    public function category(){
        $posts = image::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = image::simplePaginate(4);
        return view('images.category', compact('posts','mytime'));
    }
    public function display(){
        
        $mytime = image::now();
        $mytime->toDateTimeString();
        return view('welcome', compact('business','mytime'));
    }
    public function create(){
        return view('images.create');
    }
    public function edit(int $id){
        $post = image::findOrFail($id);
        return view('images.edit', compact('post'));
    }
    public function show(int $id){
        $post = image::findOrFail($id);
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('images.show', compact('post','mytime'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $post = new image();
        $post->name = $request->name;
        $post->image = 'images/'.$imageName;
        $post->save();
        return redirect('/image')->with('status', 'posted successfully.');
    }

    public function update(Request $request, int $id){

        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);

       $post = image::findOrFail($id);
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
            'name' => $request->name,
            'image' => $path.$filename,

         
        ]);
        return redirect('/image')->with('status', ' updated successfully.');
    }
    public function destroy(int $id){
        $post = image::findOrFail($id);
        if(File::exists($post->image)){
            File::delete($post->image);
         }
        $post->delete();
        return redirect('/image')->with('status', 'deleted successfully.');
    
    }
}
