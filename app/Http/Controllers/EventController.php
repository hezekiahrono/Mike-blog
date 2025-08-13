<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Country;
use App\Models\City;
use App\Models\Tag;
use App\Models\Event;
use App\Models\Comment;
use App\Http\Requests\EventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index():View
    {
        //
        $events = Event::with('country')->get();
       
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        //
        $countries = Country::all();
        $tags = Tag::all();

        return view('events.create', compact('countries', 'tags'));
        
    }

    public function fatchCity(Request $request)
    {
        $data['cities'] = City::where('country_id',$request->country_id)->get(['name','id']);
 
        return response()->json($data);
    }

     public function getPlans($country_id)
    {
        $cities = City::where('country_id',$country_id)->get();
        return response()->json(['cities'=>$cities]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EventRequest $request)
    {
        //
        if($request->hasFile('image')){

            $data = $request->validated();
            
           // $data['image'] = Storage::putFile('images', $request->file('image'));
           
              
             // $event = Event::create($data);
            
       $data['user_id'] = auth()->id();
      $imageName=time().$request->file('image')->getClientOriginalName();
    $path = $request->file('image')->storeAs('images',$imageName, 'public');
    $data["image"] = '/storage/'.$path;
   
              $data['user_id'] = auth()->id();
            $data['slug'] = Str::slug($request->title);
             $event = Event::create( $data);
              $event->tags()->attach($request->tags);
              
               return redirect('/events')->with('created successfully.');

        } else{
            return back();
        }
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
         $event = Event::findOrFail($id);
        $evente = Event::simplePaginate(3);
        // $post = Event::with('comments','user')->findOrFail($id); 
         $eventee = Event::simplePaginate(3);
        $mytime = Carbon::now();
 $mytime->toDateTimeString();

 if (Auth::check()) {
    $user = Auth::user();
    $userName = $user->name; // Assuming 'name' is a column in your 'users' table
} else {
    // User is not logged in
    $userName = null;
}

 //$posts = Event::with('comments')->where('user_id')->orderBy('id', 'desc')->simplePaginate(3);
 
//$saveEvent = $event->savedevent()->where('user_id', auth()->id())->first();
$attendings = $event->attendants()->where('user_id', auth()->id())->first();
    
        return view('events.show', compact('event','mytime','evente',
         'eventee','userName','attendings'));
    }
    

    public function like($id){

        $event = Event::findOrFail($id);

       $like = $event->likes()->where('user_id', auth()->id()->first());
         return view('events.show', compact('like','event'));

    }
    public function unlike($id){

          $like=auth()->user();
        $like->likes()->detach($id);
         return view('events.show', compact('like',));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Event $event)
    {
        //
         $countries = Country::all();
         
        $cities = City::where('country_id')->get();
        $tags = Tag::all();
        return view('events.edit', compact('event','countries', 'tags','cities'));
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

		 $data = $request->validate([
            'title' => 'required|max:155|min:2',
            
             'description' =>'required',
             'start_time' =>'required',
             'start_date' =>'required',
              'stop_date' =>'required',
              'image' =>'nullable',
              'address' => 'required|max:155|min:2',
              'num_tickets' =>'required',
              'country_id' =>'required',
               
               'city_id' =>'required',
               'tags' => 'required|exists:tags,id',

         ]);
		//  if($request->hasFile('image')){
		// 	  File::delete($event->image);
        //     $data['image'] = Storage::putFile('events', $request->file('image'));
			
            
            

        // } 
         $event = Event::findOrFail($id);
         if($request->hasFile('image')){
            Storage::delete($event->image);
             $imageName=time().$request->file('image')->getClientOriginalName();
           $path = $request->file('image')->storeAs('images',$imageName, 'public');
           $image =  $requestData["image"] = '/storage/'.$path;
        
         }
		 // $event = Event::create($data);
           $slug = $data['slug'] = Str::slug($request->title);
           $attach = $event->tags()->sync($request->tags);
         $event->update([
             'title' => $request->title,
             'description' => $request->description,
                'start_time' => $request->start_time,
                 'start_date' => $request->start_date,
                 'stop_date' => $request->stop_date,
                  'address' => $request->address,
                   'num_tickets' => $request->num_tickets,
                    'country_id' => $request->country_id,
                     'city_id' => $request->country_id,
             'image' => $image,
             'slug' => $slug,
             'tags' => $attach

         ]);
             
               return redirect('/events')->with('status', 'updated successfully.');
    }
    public function category(){
        $event = Event::with('country','tags','user','city')->orderBy('created_at','desc')->get();
        $mytime = Carbon::now();
        $mytime->toDateTimeString();
        $event = Event::simplePaginate(4);
       
        return view('events.category', compact('event','mytime'));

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
         $event = Event::findOrFail($id);
    // if(File::exists( $event->image)){
    //     File::delete( $event->image);
    //  }
     $event->delete();
    return redirect('/events')->with('status', 'Deleted successfully.');
    }
}
