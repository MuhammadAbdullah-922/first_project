{{-- 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello</h1>
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('home')  }}">Home</a>

    <br>
    <br>
    
    {{4+2}}
<br>
    {{"Helo"}}
    <br>
    <br>

    {{"<h1>Hello</h1>"}}
    {!!"<p>This is blade template </p>"!!}
 
    
    
</body>
</html>

@php
$user=1;
$u=["A","B","C"];


@endphp
<ul>
@foreach($u as $a)
@if($loop->even)
<li style="color:green;">{{$a}}</li> 
@elseif($loop->odd)
<li style="color:red;">{{$a}}</li> 
@else
<li>{{$a}}</li> 


   @endif
   


@endforeach
</ul>
 {{$user}}
 

 @php
// $fruits=["one" =>"Orange", "two"=>"apple","three"=>"Stwaberry"];
 $fruits=[];

$boolean=true;

@endphp
 
@includeUnless($boolean,'pages.header', ['name' => $fruits])
        
<h1>This is home</h1>

@include('pages.footer')
{{-- silent include  file
@includeif('pages.content') --}}

 

 @extends('layout.main_layout')
 @section('title')
Home


 @endsection




 @section('sidebar')
 
 @parent
 <p>New data</p>


@endsection
 
 
