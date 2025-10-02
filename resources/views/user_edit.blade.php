<link rel="stylesheet" href="{{asset('assets/css/styleForm.css')}}">
@extends('master')

@section('content')


<main class='containe'>

    <h2>Edit:</h2>
    <div>
        @if (session()->has('message'))
            {{ session()->get('message') }}
        @endif
    </div>

    <form action="{{ Route('users.update', ['user' => $user->id] )}}" method="POST">
        @csrf

        <input type="hidden" name="_method" value="PUT">

        <div class="input-box">
            <input type="text" name ="name" value ="{{ $user->name}}">
        </div>
        
        <div class="input-box">
            <input type="text" name ="email" value ="{{ $user->email}}">
        </div>

        <button type="submit" class = "button">Update</button>
    </form>

    <a href="{{ route('users.index') }}"> List Users</a>
</main>

@endsection

