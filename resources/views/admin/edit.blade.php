<html>
@extends('dashboard.main')
  <head>
  @section('css')
  @endsection

  <link  rel="stylesheet" href="{{asset('assets/css/edit.css')}}" />
</head>
<body>
@section('content')
<div id="form-main">
  <div id="form-div">
    <form 
    action="{{ url('admin/'.$post->id.'/edit') }}"
        enctype="multipart/form-data"
        method="POST"
    class="form" id="form1">
    @csrf
    @method('PUT')
      <p class="name">
        <input name="name" type="text" class="validate[required,length[0,100]] feedback-input"
        value="{{$post->name}}" placeholder="Name" id="name" />
      </p>
      <p class="text">
        <textarea name="description" rows="8" class="validate[required] feedback-input" id="comment" placeholder="Comment">
          {{$post->description}}

        </textarea>
      </p>
      <textarea
          
            rows="6"
            type="text"
            name="link"
            id="message"
            placeholder="Link"
            class="formbold-form-input"
          >trim({{$post->link}})</textarea>
        </div>
      
      <p class="email">
        <input name="image"    type = "file" class=" feedback-input" id="email" placeholder="File" />
      </p>
      
     
      
      
      <div class="submit">
        <input type="submit" value="update" id="button-blue"/>
        <div class="ease"></div>
      </div>
    </form>
  </div>
  @endsection

</body>
  </html>
  
