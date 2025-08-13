<html>
@extends('dashboard.main')
<head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/css'>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link href="{{asset('assets/css/table3.css')}}" rel="stylesheet" />




@section('css')
@endsection
</head>
@section('content')
<div class="col-sm-4">
<a href = "{{url('business/create')}}"  class="btn btn-info add-new"><i class="fa fa-plus"></i> Add New</a>
<a href = "{{ url()->previous()}}"  class="btn btn-info add-new" style="background-color:green;"> Return</a>
</div>
<body>

<section class="ftco-section">

<div class="container">

			

@if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif


<div class="row">

<div class="col-md-12">
<div class="table-wrap">



<table class="table" style="width:100%;">
    <thead class="thead-primary">
        <tr>
            <th style="width:150px;">Business Type</th>
            <th>Description</th>
            <th style="width:150px;">Image</th>
            <th>Link</th>
            <th style="width:150px;">Action</th>
</tr>
</thead>
<tbody>
@if(!empty($posts))
    @foreach ($posts as $item)
    <tr>
        <td>{{$item->business_type}}</td>
        <td  style="display: inline-block;white-space: word-wrap;">{{$item->description}}</td>
        <td> <img src="{{ asset($item->image)}}" style="width:70px; height:70px;" alt=""> </td>
        <td>{{$item->link}}</td>
        <td>
            <a class="add" title="Add" data-toggle="tooltip"><i class="material-icons">&#xE03B;</i></a>
            <a href="{{url('business/'.$item->id.'/edit')}}" class="edit" title="Edit" data-toggle="tooltip"><i class="material-icons">&#xE254;</i></a>
            <a href="{{url('business/'.$item->id.'/delete')}}" class="delete" title="Delete" data-toggle="tooltip"> <i class="material-icons">&#xE872;</i></a>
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
</div>
</div>
	</section>
</body>
</htmL>
@endsection
@section('scripts')
@endsection