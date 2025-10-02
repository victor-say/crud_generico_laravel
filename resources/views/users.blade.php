@extends('master')


<link rel="stylesheet" href="{{ asset('css/style.css')}}">


@section('content')

<h2>Users:</h2>

<a href="{{ route('users.create') }}">Create</a>

<hr>

<div class ="table-container">

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th colspan="2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>
                        <a href="{{ route('users.edit', ['user' => $user->id]) }}">Edit</a>
                    </td>
                    <td>
                        <a href="{{ route('users.show', ['user' => $user->id]) }}">Show</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

<hr>

@endsection