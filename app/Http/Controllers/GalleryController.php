<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\image;
use App\Models\Gallery;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;


class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index():View
    {
        //
        $galleries = auth()->user()->galleries;
        return view('galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('galleries.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
//         $request->validate([
//         'caption' => 'required',
// 'user_id' => 'nullable',
//         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif'
//     ]);

//     $imageName=time().$request->file('image')->getClientOriginalName();
//     $path = $request->file('image')->storeAs('images',$imageName, 'public');
//     $gallery["image"] = '/storage/'.$path;
     
//    // $imageName = Storage::putFile('images', $request->file('image'));
    
//     $gallery = new Gallery();
//     $gallery['user_id'] = auth()->id();
//     $gallery->caption = $request->caption;
//     $gallery->image = $imageName;
//     $gallery->save();

      $requestData = $request->all();
      $requestData['user_id'] = auth()->id();
      $imageName=time().$request->file('image')->getClientOriginalName();
    $path = $request->file('image')->storeAs('images',$imageName, 'public');
    $requestData["image"] = '/storage/'.$path;
    Gallery::create($requestData);

    return redirect('/galleries')->with('status', 'created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $gallery = Gallery::findOrFail($id);
        return view('galleries.edit', compact('gallery'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([

            'caption' => 'required|max:255|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

        ]);
         $gallery = Gallery::findOrFail($id);
         if($request->hasFile('image')){
            Storage::delete($gallery->image);
             $imageName=time().$request->file('image')->getClientOriginalName();
           $path = $request->file('image')->storeAs('images',$imageName, 'public');
           $image =  $requestData["image"] = '/storage/'.$path;
         }

          $gallery->update([
            'caption' => $request->caption,
             'image' => $image
         

         
        ]);
        return redirect('/galleries')->with('status', 'Product created successfully.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $gallery = Gallery::findOrFail($id);
       $image_path= public_path('/storage/images/'.$gallery->image);
        if(file_exists($image_path)){
            unlink($image_path);
        }
    $gallery->delete();
    return redirect('/galleries')->with('status', 'Deleted successfully.');

    }
}
