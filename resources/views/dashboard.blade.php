@extends('layout')

@section('title','Dashboard')

@section('content')
<h2>Dashboard</h2>

<p>
Bienvenue {{ auth()->user()->name }} <br>
Rôle : {{ auth()->user()->role }}
</p>
@endsection
