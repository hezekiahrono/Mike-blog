<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\Technology;
use App\Models\Business;
use App\Models\Sport;
use App\Models\Event;
use App\Models\Entertainment;
use App\Models\image;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;



class PostsController extends Controller
{
    //
    public function index(){
        $posts = Posts::get();
        $posts = Posts::simplePaginate(6);
        return view('admin.index', compact('posts'));
    }
    public function category(){
        $posts = Posts::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Posts::simplePaginate(2);
        return view('admin.category', compact('posts','mytime'));
    }
    public function display(){
        $posts = Posts::get();
        $sport = Sport::get();
        $sliders = image::get();
        $posts = Posts::simplePaginate(4);
        $technology = Technology::get();
        $entertainment=Entertainment::get();
        $business=Business::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('welcome', compact('sliders','posts','technology','business','mytime','sport','entertainment'));
    }
    public function create(){
        return view('admin.create');
    }
    public function edit(int $id){
        $post = Posts::findOrFail($id);
        return view('admin.edit', compact('post'));
    }
    public function show(int $id){
        
        $post = Posts::findOrFail($id);
       $posts = Posts::simplePaginate(2);
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('admin.show', compact('post','mytime','posts'));
    }
   
  
    public function update(Request $request, int $id){

        $request->validate([

            'name' => 'required|max:255|string',
            'description' => 'required',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

        ]);

       $post = Posts::findOrFail($id);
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
            $description= 'description' => $request->description,
            urlencode($description),
             'link' => $request->link,
            'image' => $path.$filename,

         
        ]);
        return redirect('/admin')->with('status', 'Product created successfully.');
    }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'link' => 'nullable',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);
    $imageName = time().'.'.$request->image->extension();
    $request->image->move(public_path('images'), $imageName);
    $post = new Posts();
    $post->name = $request->name;
    $description = $post->description = $request->description;
    urlencode($description);
    $post->link = $request->link;
    $post->image = 'images/'.$imageName;
    $post->save();
    return redirect('/admin')->with('status', 'created successfully.');
}
public function destroy(int $id){
    $post = Posts::findOrFail($id);
    if(File::exists($post->image)){
        File::delete($post->image);
     }
    $post->delete();
    return redirect('/admin')->with('status', 'Product created successfully.');

}

}
