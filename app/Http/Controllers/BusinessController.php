<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class BusinessController extends Controller
{
    //
    public function index(){
        $posts = Business::get();
        $posts = Business::simplePaginate(6);
        $title="it is working";
        return view('business.index', compact('posts','title'));
    }
    public function category(){
        $posts = Business::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $posts = Business::simplePaginate(4);
        return view('business.category', compact('posts','mytime'));
    }
    public function display(){
        $business = Business::get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        return view('welcome', compact('business','mytime'));
    }
    public function create(){
        return view('business.create');
    }
    public function edit(int $id){
        $post = Business::findOrFail($id);
        return view('business.edit', compact('post'));
    }
    public function show(int $id){
        $post = Business::findOrFail($id);
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
         $posts = Business::simplePaginate(2);
        return view('business.show', compact('post','mytime','posts'));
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
        $post = new Business();
        $post->business_type = $request->business_type;
        $post->description = $request->description;
        $post->link = $request->link;
        $post->image = 'images/'.$imageName;
        $post->save();
        return redirect('/business')->with('status', 'posted successfully.');
    }

    public function update(Request $request, int $id){

        $request->validate([

            'business_type' => 'required|max:255|string',
            'description' => 'required',
            'link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

        ]);

       $post = Business::findOrFail($id);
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
        return redirect('/business')->with('status', ' updated successfully.');
    }
    public function destroy(int $id){
        $post = Business::findOrFail($id);
        if(File::exists($post->image)){
            File::delete($post->image);
         }
        $post->delete();
        return redirect('/business')->with('status', 'deleted successfully.');
    
    }
    
}
