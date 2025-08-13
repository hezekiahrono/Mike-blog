<!DOCTYPE html>
<html lang="en">
@extends('menu')
<head>
     @section('css')
@endsection
</head>

<body>
@section('content')
    <!-- Topbar Start -->
    
    <!-- Topbar End -->


    <!-- Navbar Start -->
    
    <!-- Navbar End -->


    <!-- Breadcrumb Start -->
   
    <!-- Breadcrumb End -->


    <!-- News With Sidebar Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- News Detail Start -->
                    
                    <div class="position-relative mb-3">
                        <img class="img-fluid w-100" img src="{{ asset($event->image)}}" style="object-fit: cover;">
			 <div class="overlay position-relative bg-light">
                            <div class="mb-3">
                                <a href="">Event details</a>
                                <span class="px-1">/</span>
                                <span>Published on:
                                {{date('d-m-Y', strtotime($event->created_at))}}
                                </span>
                            </div>
                            <div>
							<div>
							
                                <h3 class="mb-3" style="line-height:0.5;">
								<span style="color:pink;" class="text-2xl">Title:</span>
								{{$event->title}}</h3>
								</div>
								<div style="line-height:0.5;">
								<span style="color:pink;">Description:</span>
                                <p style="display: inline-block; white-space: pre-wrap;">{{$event->description}}</p>
								</div>
								<div style="line-height:0.5;">
								<span style="color:pink;" >Event user:</span>
								  <p style="display: inline-block; white-space: pre-wrap;">{{$event->user->name}}</p>
								  </div>
								  <div style="line-height:0.5;">
								<span style="color:pink;">Email:</span>
								  <p style="display: inline-block; white-space: pre-wrap;">{{$event->user->email}}</p>
								  </div>
								  
								   <div style="line-height:0.5;">
								<span style="color:pink;">Country:</span>
								  <p style="display: inline-block; white-space: pre-wrap;">{{$event->country->name}}</p>
								  </div>
								   <div style="line-height:0.5;">
								<span style="color:pink;">City:</span>
								  <p style="display: inline-block; white-space: pre-wrap;">{{$event->city->name}}</p>
								  </div>
								  
								   <div style="line-height:0.5;">
								<span style="color:pink;">Start Date:</span>
								  <p style="display: inline-block; white-space: pre-wrap;">{{date('d-m-Y', strtotime($event->start_date))}}</p>
								  </div>
								  
								   <div style="line-height:0.5;">
								<span style="color:pink;">End Date:</span>
								  <p style="display: inline-block; white-space: pre-wrap;">{{date('d-m-Y', strtotime($event->stop_date))}}</p>
								  </div>
								  
								  
								   <div style="line-height:0.5;">
								<span style="color:pink;">Start Time:</span>
								  <time style="display: inline-block; white-space: pre-wrap;">{{$event->start_time}}</time>
								  </div>
                                
                                <!-- <p><a href="{{$event->link}}">click here to check more on you tube</a></p> -->
                               
                            </div>
                        </div>
                    </div>
                   
                   
                    <!-- News Detail End -->

                    <!-- Comment List Start -->
                     <form action="{{route('events.like', $event)}}" 
                        
                        method="POST">
                            @csrf
						<button type="submit" >
                            @auth()
                            @if($event->isLikedby(auth()->user()))
                            <span class ="fas fa-heart">unlike</span>
                            @else
                             <span class ="fas fa-heart">like</span>
                                @endif
                            
                             </button>
                              @endauth()

                              <span class="text-gray-centered">{{$event->likes()->count()}}likes</span>
                            
						</form>
                        
                     
                      
                        
                         <hr>

					
                     @foreach( $event ->comments as $posts)
                     
                   
                        <strong>{{$posts->user->name}}</strong>
                        {{$posts->created_at->diffForHumans()}}
                        
                        {{$posts->content}}



@endforeach


@auth
                     <div class="bg-light mb-3" style="padding: 30px;">
                        <h3 class="mb-4">Leave a comment</h3>
                       
                    <form action="{{route('events.comments.store', $event)}}"  method="POST">
                            @csrf
                             <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea  name="content" id="message" cols="30" rows="5" class="form-control"></textarea>
                            </div>
                            <div class="form-group mb-0">
                                <input type="submit" value="Leave a comment"
                                    class="btn btn-primary font-weight-semi-bold py-2 px-3">
                            </div>
                        </form>
                    </div>
					@endauth
                    
                        
                      
                       
                    
                    <!-- Comment List End -->

                   
                </div>

                <div class="col-lg-4 pt-3 pt-lg-0">
                    <!-- Social Follow Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Follow Us</h3>
                        </div>
                        <div class="d-flex mb-3">
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none mr-2" style="background: #39569E;">
                                <small class="fab fa-facebook-f mr-2"></small><small>12,345 Fans</small>
                            </a>
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none ml-2" style="background: #52AAF4;">
                                <small class="fab fa-twitter mr-2"></small><small>12,345 Followers</small>
                            </a>
                        </div>
                        <div class="d-flex mb-3">
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none mr-2" style="background: #0185AE;">
                                <small class="fab fa-linkedin-in mr-2"></small><small>12,345 Connects</small>
                            </a>
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none ml-2" style="background: #C8359D;">
                                <small class="fab fa-instagram mr-2"></small><small>12,345 Followers</small>
                            </a>
                        </div>
                        <div class="d-flex mb-3">
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none mr-2" style="background: #DC472E;">
                                <small class="fab fa-youtube mr-2"></small><small>12,345 Subscribers</small>
                            </a>
                            <a href="" class="d-block w-50 py-2 px-3 text-white text-decoration-none ml-2" style="background: #1AB7EA;">
                                <small class="fab fa-vimeo-v mr-2"></small><small>12,345 Followers</small>
                            </a>
                        </div>
                    </div>
                    <!-- Social Follow End -->

                    <!-- Newsletter Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Newsletter</h3>
                        </div>
                        <div class="bg-light text-center p-4 mb-3">
                            <p>Sign up for updates on my posts</p>
                            <div class="input-group" style="width: 100%;">
                                <input type="text" class="form-control form-control-lg" placeholder="Your Email">
                                <div class="input-group-append">
                                    <button class="btn btn-primary">Sign Up</button>
                                </div>
                            </div>
                            <small>provide your email address</small>
                        </div>
                    </div>
                    <!-- Newsletter End -->

                    <!-- Ads Start -->
                    <div class="mb-3 pb-3">
                        <a href=""><img class="img-fluid" src="{{ asset('assets/img/news-500x280-4.jpg') }}"  alt=""></a>
                    </div>
                    <!-- Ads End -->

                    <!-- Popular News Start -->
                    <div class="pb-3">
                        <div class="bg-light py-2 px-4 mb-3">
                            <h3 class="m-0">Other Topics</h3>
                        </div>
						@foreach ($evente as $item)
                        <div class="d-flex mb-3">
                             <img src="{{ asset($item->image)}}" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="w-100 d-flex flex-column justify-content-center bg-light px-3" style="height: 100px;">
                                <div class="mb-1" style="font-size: 13px;">
                                   <a href="{{url('events/'.$item->id.'/show')}}">Events</a>
                                    <span class="px-1">/</span>
                                    <span>published on: {{date('d-m-Y', strtotime($item->created_at))}}</span>
                                </div>
                                 <a class="h6 m-0" href="{{url('events/'.$item->id.'/show')}}">{{$item->title}}</a>
                            </div>
                        </div>
						@endforeach
                       
                        <div class="row">
                        <div class="col-12">
                            <nav aria-label="Page navigation">
                              <ul class="pagination justify-content-center">
                               @if(!empty($evente))
         <div class="paginationWrapper">
            {{ $evente->links() }}
         </div>
         @endif
                              </ul>
                            </nav>
                        </div>
                    </div>
                       
                      
                    </div>
                    <!-- Popular News End -->

                    <!-- Tags Start -->
					 <!-- Tags End -->
                  
    <!-- News With Sidebar End -->


    <!-- Footer Start -->
@endsection
@section('scripts')
@endsection
</body>

</html>