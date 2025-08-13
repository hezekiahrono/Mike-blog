<html>
@extends('dashboard.main')
<head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bootstrap Table with Add and Delete Row Feature</title>

<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

<link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/css'>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">


<link href="{{asset('assets/css/table3.css')}}" rel="stylesheet" />



@section('css')
@endsection
</head>
<body>
    @section('content')
<section class="ftco-section">


<div class="container">
<div class="table-wrapper">
<div class="table-title">
<div class="row">
<div class="col-sm-8"><h2>Technology <b>Details</b></h2></div>

<div class="col-sm-4">
<a href = "{{url('technology/create')}}"  class="btn btn-info add-new"><i class="fa fa-plus"></i> Add New</a>
<a href = "{{ url()->previous()}}"  class="btn btn-info add-new" style="background-color:green;"> Return</a>
</div>

@if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
</div>
</div>

<table  class="table" style="width:100%;">
    <thead class="thead-primary">
        <tr>
            <th style="width:150px;">Technology Type</th>
            <th>Description</th>
            <th>Link</th>
            <th style="width:150px;">Image</th>
            <th style="width:150px;">Action</th>
</tr>
</thead>
<tbody>
@if(!empty($posts))
    @foreach ($posts as $item)
    <tr>
        <td>{{$item->business_type}}</td>
        <td  style="display: inline-block; white-space: word-wrap;"> {{$item->description}}</td>
        <td>{{$item->link}}</td>
        <td> <img src="{{ asset($item->image)}}" style="width:70px; height:70px;" alt=""> </td>
       
        <td>
            <a class="add" title="Add" data-toggle="tooltip"><i class="material-icons">&#xE03B;</i></a>
            <a href="{{url('technology/'.$item->id.'/edit')}}" class="edit" title="Edit" data-toggle="tooltip"><i class="material-icons">&#xE254;</i></a>
            <a href="{{url('technology/'.$item->id.'/delete')}}" class="delete" title="Delete" data-toggle="tooltip"> <i class="material-icons">&#xE872;</i></a>
</td>

</td>
</tr>
@endforeach
@endif
</tbody>
</table>
@if(!empty($posts))
         <div class="paginationWrapper">
            {{ $posts->links() }}
         </div>
         @endif
</div>
</div>
</section>
</body>
</htmL>
@endsection
@section('scripts')
@endsection