<link rel="stylesheet" href="{{asset('assets/css/styleForm.css')}}">
@extends('master')


@section('content') 


<main class ="containe">
        
    <h2>Create:</h2>
    <div>
        @if (session()->has('message'))
            {{ session()->get('message') }}
        @endif
    </div>

    <form action="{{ Route('users.store' )}}" method="POST">
        @csrf
        <div class='input-box'>
            <input type="text" name ="name" placeholder="your name">
        </div>
        <div  class='input-box'>
             <input type="email" name ="email" placeholder="your email">
        </div>
        <div class='input-box'>
            <input type="password" name ="password" placeholder="your password">
        </div>
    
        <div>
           <button type="submit" class ='button'>Create</button>
        </div>
    </form>

    <a href="{{ route('users.index') }}"> List Users</a>

</main>

@endsection